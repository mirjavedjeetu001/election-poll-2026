<?php

namespace App\Http\Controllers;

use App\Models\Party;
use App\Models\Vote;
use App\Models\YesnoVote;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;

class VoteController extends Controller
{
    // ভোটিং এর সময়সীমা
    private $voteStartTime;
    private $voteEndTime;

    public function __construct()
    {
        // ভোটিং এখন থেকে শুরু, ১০ ফেব্রুয়ারি ২০২৬ বিকাল ৩টায় শেষ
        $this->voteStartTime = Carbon::now('Asia/Dhaka');
        $this->voteEndTime = Carbon::create(2026, 2, 10, 15, 0, 0, 'Asia/Dhaka');
    }

    // IP থেকে লোকেশন পাওয়া
    private function getLocationFromIp($ip)
    {
        try {
            // Local/private IP check
            if (in_array($ip, ['127.0.0.1', '::1']) || str_starts_with($ip, '192.168.') || str_starts_with($ip, '10.')) {
                return [
                    'city' => 'Local',
                    'region' => 'Development',
                    'country' => 'Bangladesh'
                ];
            }
            
            $response = Http::timeout(3)->get("http://ip-api.com/json/{$ip}?fields=city,regionName,country");
            
            if ($response->successful()) {
                $data = $response->json();
                return [
                    'city' => $data['city'] ?? 'Unknown',
                    'region' => $data['regionName'] ?? 'Unknown',
                    'country' => $data['country'] ?? 'Unknown'
                ];
            }
        } catch (\Exception $e) {
            // Fallback
        }
        
        return [
            'city' => 'Unknown',
            'region' => 'Unknown', 
            'country' => 'Bangladesh'
        ];
    }

    public function index()
    {
        $allParties = Party::all();
        
        // প্রতিটি পার্টির জন্য বাতিল ভোট বাদ দিয়ে সঠিক ভোট সংখ্যা গণনা
        $parties = [];
        foreach ($allParties as $party) {
            $actualVoteCount = Vote::where('party_id', $party->id)->where('is_banned', false)->count();
            $parties[] = (object)[
                'id' => $party->id,
                'name' => $party->name,
                'symbol' => $party->symbol,
                'color' => $party->color,
                'vote_count' => $actualVoteCount
            ];
        }
        
        // সর্বোচ্চ ভোট অনুযায়ী সাজানো
        usort($parties, function($a, $b) {
            return $b->vote_count - $a->vote_count;
        });
        
        $totalPartyVotes = Vote::where('is_banned', false)->count();
        $totalYesnoVotes = YesnoVote::where('is_banned', false)->count();
        $yesVotes = YesnoVote::where('vote', 'yes')->where('is_banned', false)->count();
        $noVotes = YesnoVote::where('vote', 'no')->where('is_banned', false)->count();
        
        $now = Carbon::now('Asia/Dhaka');
        
        $votingStatus = 'not_started';
        if ($now >= $this->voteStartTime && $now <= $this->voteEndTime) {
            $votingStatus = 'ongoing';
        } elseif ($now > $this->voteEndTime) {
            $votingStatus = 'ended';
        }

        $partyWinner = null;
        $yesnoWinner = null;
        if ($votingStatus === 'ended') {
            // সর্বোচ্চ ভোটপ্রাপ্ত পার্টি (বাতিল বাদে) - টাই হলে কোনো বিজয়ী নেই
            if (!empty($parties) && count($parties) >= 2) {
                // Check if top 2 parties are tied
                if ($parties[0]->vote_count > $parties[1]->vote_count) {
                    $partyWinner = $parties[0];
                }
                // If tied, partyWinner stays null (no winner)
            } elseif (!empty($parties) && count($parties) === 1) {
                $partyWinner = $parties[0];
            }
            $yesnoWinner = $yesVotes > $noVotes ? 'yes' : ($noVotes > $yesVotes ? 'no' : null);
        }

        return view('vote', compact(
            'parties', 
            'totalPartyVotes', 
            'totalYesnoVotes',
            'yesVotes',
            'noVotes',
            'votingStatus', 
            'partyWinner',
            'yesnoWinner'
        ));
    }

    public function voteParty(Request $request)
    {
        $now = Carbon::now('Asia/Dhaka');
        
        // সময় চেক
        if ($now < $this->voteStartTime) {
            return response()->json([
                'success' => false,
                'message' => 'ভোটিং এখনও শুরু হয়নি। ৯ ফেব্রুয়ারি রাত ১০টায় শুরু হবে।'
            ]);
        }

        if ($now > $this->voteEndTime) {
            return response()->json([
                'success' => false,
                'message' => 'ভোটিং শেষ হয়ে গেছে।'
            ]);
        }

        $request->validate([
            'party_id' => 'required|exists:parties,id',
            'device_fingerprint' => 'required|string',
            'phone' => 'required|regex:/^01[0-9]{9}$/',
            'email' => 'required|email',
            'district' => 'required|string'
        ]);

        $deviceFingerprint = $request->device_fingerprint . '_party';
        $phone = preg_replace('/[^0-9]/', '', $request->phone);
        $email = strtolower(trim($request->email));
        $district = $request->district;
        $ipAddress = $request->ip();

        // ইমেইল ডোমেইন ভ্যালিডেশন - MX রেকর্ড চেক
        $emailDomain = substr(strrchr($email, "@"), 1);
        if (!$this->isValidEmailDomain($emailDomain)) {
            return response()->json([
                'success' => false,
                'message' => 'এই ইমেইল ঠিকানা বৈধ নয়। একটি সত্যিকারের ইমেইল ব্যবহার করুন।'
            ]);
        }

        // ব্যান্ড চেক - ইমেইল, ফোন, বা ডিভাইস ব্যান করা আছে কিনা
        $bannedByEmail = Vote::where('email', $email)->where('is_banned', true)->exists();
        $bannedByPhone = Vote::where('phone', $phone)->where('is_banned', true)->exists();
        $bannedByDevice = Vote::where('device_fingerprint', $deviceFingerprint)->where('is_banned', true)->exists();
        
        if ($bannedByEmail || $bannedByPhone || $bannedByDevice) {
            return response()->json([
                'success' => false,
                'message' => 'আপনি ভোট দেওয়ার অনুমতি নেই। আপনার পূর্বের ভোট বাতিল করা হয়েছে।'
            ]);
        }

        // ডিভাইস চেক
        $existingDeviceVote = Vote::where('device_fingerprint', $deviceFingerprint)->first();
        if ($existingDeviceVote) {
            return response()->json([
                'success' => false,
                'message' => 'আপনি মার্কা পোলে ইতিমধ্যে ভোট দিয়েছেন।'
            ]);
        }

        // ফোন নম্বর চেক
        $existingPhoneVote = Vote::where('phone', $phone)->first();
        if ($existingPhoneVote) {
            return response()->json([
                'success' => false,
                'message' => 'এই মোবাইল নম্বর দিয়ে মার্কা পোলে ইতিমধ্যে ভোট দেওয়া হয়েছে।'
            ]);
        }

        // ইমেইল চেক
        $existingEmailVote = Vote::where('email', $email)->first();
        if ($existingEmailVote) {
            return response()->json([
                'success' => false,
                'message' => 'এই ইমেইল দিয়ে মার্কা পোলে ইতিমধ্যে ভোট দেওয়া হয়েছে।'
            ]);
        }

        // ভোট সংরক্ষণ
        Vote::create([
            'party_id' => $request->party_id,
            'device_fingerprint' => $deviceFingerprint,
            'phone' => $phone,
            'email' => $email,
            'ip_address' => $ipAddress,
            'city' => $district,
            'region' => $district,
            'country' => 'Bangladesh'
        ]);

        // পার্টির ভোট কাউন্ট বাড়ানো
        Party::where('id', $request->party_id)->increment('vote_count');

        $party = Party::find($request->party_id);
        $totalVotes = Vote::count();

        return response()->json([
            'success' => true,
            'message' => '"' . $party->symbol . '" মার্কায় আপনার ভোট সফলভাবে জমা হয়েছে!',
            'total_votes' => $totalVotes,
            'party_votes' => $party->vote_count
        ]);
    }

    public function voteYesno(Request $request)
    {
        $now = Carbon::now('Asia/Dhaka');
        
        // সময় চেক
        if ($now < $this->voteStartTime) {
            return response()->json([
                'success' => false,
                'message' => 'ভোটিং এখনও শুরু হয়নি। ৯ ফেব্রুয়ারি রাত ১০টায় শুরু হবে।'
            ]);
        }

        if ($now > $this->voteEndTime) {
            return response()->json([
                'success' => false,
                'message' => 'ভোটিং শেষ হয়ে গেছে।'
            ]);
        }

        $request->validate([
            'vote' => 'required|in:yes,no',
            'device_fingerprint' => 'required|string',
            'phone' => 'required|regex:/^01[0-9]{9}$/',
            'email' => 'required|email',
            'district' => 'required|string'
        ]);

        $deviceFingerprint = $request->device_fingerprint . '_yesno';
        $phone = preg_replace('/[^0-9]/', '', $request->phone);
        $email = strtolower(trim($request->email));
        $district = $request->district;
        $ipAddress = $request->ip();

        // ইমেইল ডোমেইন ভ্যালিডেশন - MX রেকর্ড চেক
        $emailDomain = substr(strrchr($email, "@"), 1);
        if (!$this->isValidEmailDomain($emailDomain)) {
            return response()->json([
                'success' => false,
                'message' => 'এই ইমেইল ঠিকানা বৈধ নয়। একটি সত্যিকারের ইমেইল ব্যবহার করুন।'
            ]);
        }

        // ব্যান্ড চেক - ইমেইল, ফোন, বা ডিভাইস ব্যান করা আছে কিনা
        $bannedByEmail = YesnoVote::where('email', $email)->where('is_banned', true)->exists();
        $bannedByPhone = YesnoVote::where('phone', $phone)->where('is_banned', true)->exists();
        $bannedByDevice = YesnoVote::where('device_fingerprint', $deviceFingerprint)->where('is_banned', true)->exists();
        
        if ($bannedByEmail || $bannedByPhone || $bannedByDevice) {
            return response()->json([
                'success' => false,
                'message' => 'আপনি ভোট দেওয়ার অনুমতি নেই। আপনার পূর্বের ভোট বাতিল করা হয়েছে।'
            ]);
        }

        // ডিভাইস চেক
        $existingDeviceVote = YesnoVote::where('device_fingerprint', $deviceFingerprint)->first();
        if ($existingDeviceVote) {
            return response()->json([
                'success' => false,
                'message' => 'আপনি গণভোট পোলে ইতিমধ্যে ভোট দিয়েছেন।'
            ]);
        }

        // ফোন নম্বর চেক
        $existingPhoneVote = YesnoVote::where('phone', $phone)->first();
        if ($existingPhoneVote) {
            return response()->json([
                'success' => false,
                'message' => 'এই মোবাইল নম্বর দিয়ে গণভোট পোলে ইতিমধ্যে ভোট দেওয়া হয়েছে।'
            ]);
        }

        // ইমেইল চেক
        $existingEmailVote = YesnoVote::where('email', $email)->first();
        if ($existingEmailVote) {
            return response()->json([
                'success' => false,
                'message' => 'এই ইমেইল দিয়ে গণভোট পোলে ইতিমধ্যে ভোট দেওয়া হয়েছে।'
            ]);
        }

        // ভোট সংরক্ষণ
        YesnoVote::create([
            'vote' => $request->vote,
            'device_fingerprint' => $deviceFingerprint,
            'phone' => $phone,
            'email' => $email,
            'ip_address' => $ipAddress,
            'city' => $district,
            'region' => $district,
            'country' => 'Bangladesh'
        ]);

        $voteText = $request->vote === 'yes' ? 'হ্যাঁ' : 'না';
        $totalVotes = YesnoVote::count();

        return response()->json([
            'success' => true,
            'message' => '"' . $voteText . '" তে আপনার ভোট সফলভাবে জমা হয়েছে!',
            'total_votes' => $totalVotes
        ]);
    }

    public function getLiveResults()
    {
        $parties = Party::all();
        
        // প্রতিটি পার্টির জন্য বাতিল ভোট বাদ দিয়ে সঠিক ভোট সংখ্যা গণনা
        $partyData = [];
        foreach ($parties as $party) {
            $actualVoteCount = Vote::where('party_id', $party->id)->where('is_banned', false)->count();
            $partyData[] = [
                'id' => $party->id,
                'name' => $party->name,
                'symbol' => $party->symbol,
                'color' => $party->color,
                'vote_count' => $actualVoteCount
            ];
        }
        
        // সর্বোচ্চ ভোট অনুযায়ী সাজানো
        usort($partyData, function($a, $b) {
            return $b['vote_count'] - $a['vote_count'];
        });
        
        // বাতিল ভোট বাদ দিয়ে গণনা
        $totalPartyVotes = Vote::where('is_banned', false)->count();
        $yesVotes = YesnoVote::where('vote', 'yes')->where('is_banned', false)->count();
        $noVotes = YesnoVote::where('vote', 'no')->where('is_banned', false)->count();
        $totalYesnoVotes = $yesVotes + $noVotes;
        
        // বাতিল ভোটের সংখ্যা
        $bannedPartyVotes = Vote::where('is_banned', true)->count();
        $bannedYesnoVotes = YesnoVote::where('is_banned', true)->count();
        
        $now = Carbon::now('Asia/Dhaka');
        
        $votingStatus = 'not_started';
        if ($now >= $this->voteStartTime && $now <= $this->voteEndTime) {
            $votingStatus = 'ongoing';
        } elseif ($now > $this->voteEndTime) {
            $votingStatus = 'ended';
        }

        $partyWinner = null;
        $yesnoWinner = null;
        if ($votingStatus === 'ended') {
            // সর্বোচ্চ ভোটপ্রাপ্ত পার্টি (বাতিল বাদে) - টাই হলে কোনো বিজয়ী নেই
            if (!empty($partyData) && count($partyData) >= 2) {
                // Check if top 2 parties are tied
                if ($partyData[0]['vote_count'] > $partyData[1]['vote_count']) {
                    $partyWinner = $partyData[0];
                }
                // If tied, partyWinner stays null (no winner)
            } elseif (!empty($partyData) && count($partyData) === 1) {
                $partyWinner = $partyData[0];
            }
            $yesnoWinner = $yesVotes > $noVotes ? 'yes' : ($noVotes > $yesVotes ? 'no' : null);
        }

        return response()->json([
            'parties' => $partyData,
            'total_party_votes' => $totalPartyVotes,
            'yes_votes' => $yesVotes,
            'no_votes' => $noVotes,
            'total_yesno_votes' => $totalYesnoVotes,
            'voting_status' => $votingStatus,
            'party_winner' => $partyWinner,
            'yesno_winner' => $yesnoWinner,
            'banned_party_votes' => $bannedPartyVotes,
            'banned_yesno_votes' => $bannedYesnoVotes
        ]);
    }

    public function checkVoteStatus(Request $request)
    {
        $deviceFingerprint = $request->device_fingerprint;
        $hasVotedParty = Vote::where('device_fingerprint', $deviceFingerprint . '_party')->exists();
        $hasVotedYesno = YesnoVote::where('device_fingerprint', $deviceFingerprint . '_yesno')->exists();
        
        // ব্যান চেক
        $isBannedParty = Vote::where('device_fingerprint', $deviceFingerprint . '_party')->where('is_banned', true)->exists();
        $isBannedYesno = YesnoVote::where('device_fingerprint', $deviceFingerprint . '_yesno')->where('is_banned', true)->exists();
        
        return response()->json([
            'has_voted_party' => $hasVotedParty,
            'has_voted_yesno' => $hasVotedYesno,
            'is_banned_party' => $isBannedParty,
            'is_banned_yesno' => $isBannedYesno
        ]);
    }

    // লোকেশন ওয়াইজ ভোট স্ট্যাটস
    public function getLocationStats()
    {
        $parties = Party::all();
        
        // এলাকা ওয়াইজ মার্কা ভোট (বাতিল বাদ)
        $locationPartyVotes = Vote::select('region', 'party_id', DB::raw('count(*) as vote_count'))
            ->where('is_banned', false)
            ->whereNotNull('region')
            ->groupBy('region', 'party_id')
            ->get()
            ->groupBy('region');
        
        $locationStats = [];
        foreach ($locationPartyVotes as $region => $votes) {
            $regionData = [
                'region' => $region,
                'total_votes' => $votes->sum('vote_count'),
                'parties' => []
            ];
            
            foreach ($parties as $party) {
                $partyVote = $votes->firstWhere('party_id', $party->id);
                $regionData['parties'][$party->symbol] = $partyVote ? $partyVote->vote_count : 0;
            }
            
            $locationStats[] = $regionData;
        }
        
        // সর্বোচ্চ ভোটের ক্রমানুসারে সাজানো
        usort($locationStats, function($a, $b) {
            return $b['total_votes'] - $a['total_votes'];
        });
        
        // গণভোট লোকেশন স্ট্যাটস (বাতিল বাদ)
        $locationYesnoVotes = YesnoVote::select('region', 'vote', DB::raw('count(*) as vote_count'))
            ->where('is_banned', false)
            ->whereNotNull('region')
            ->groupBy('region', 'vote')
            ->get()
            ->groupBy('region');
        
        $yesnoLocationStats = [];
        foreach ($locationYesnoVotes as $region => $votes) {
            $yesnoLocationStats[] = [
                'region' => $region,
                'yes' => $votes->firstWhere('vote', 'yes')?->vote_count ?? 0,
                'no' => $votes->firstWhere('vote', 'no')?->vote_count ?? 0,
                'total' => $votes->sum('vote_count')
            ];
        }
        
        usort($yesnoLocationStats, function($a, $b) {
            return $b['total'] - $a['total'];
        });
        
        return response()->json([
            'party_location_stats' => $locationStats,
            'yesno_location_stats' => $yesnoLocationStats,
            'total_regions' => count($locationStats)
        ]);
    }

    // ইমেইল ডোমেইন ভ্যালিড কিনা চেক করা (MX রেকর্ড দেখে)
    private function isValidEmailDomain($domain)
    {
        // সাধারণ জনপ্রিয় ইমেইল ডোমেইন যেগুলো সবসময় গ্রহণযোগ্য
        $popularDomains = [
            'gmail.com', 'yahoo.com', 'outlook.com', 'hotmail.com', 'live.com',
            'icloud.com', 'me.com', 'mac.com', 'aol.com', 'protonmail.com',
            'zoho.com', 'yandex.com', 'mail.com', 'gmx.com', 'inbox.com',
            'yahoo.co.uk', 'yahoo.co.in', 'outlook.co.uk', 'hotmail.co.uk',
            'edu.bd', 'ac.bd', 'gov.bd', 'org.bd', 'net.bd', 'com.bd'
        ];

        // জনপ্রিয় ডোমেইন বা .edu/.gov/.ac ডোমেইন হলে সরাসরি গ্রহণ
        if (in_array($domain, $popularDomains) || 
            str_ends_with($domain, '.edu') || 
            str_ends_with($domain, '.gov') || 
            str_ends_with($domain, '.ac.bd') ||
            str_ends_with($domain, '.edu.bd')) {
            return true;
        }

        // MX রেকর্ড চেক করা
        try {
            $mxRecords = [];
            if (checkdnsrr($domain, 'MX')) {
                return true;
            }
            // MX না থাকলে A রেকর্ড চেক
            if (checkdnsrr($domain, 'A')) {
                return true;
            }
        } catch (\Exception $e) {
            // DNS চেক ব্যর্থ হলে, সতর্কতার জন্য গ্রহণ করা
            return true;
        }

        return false;
    }

    // Public API to get banned votes list (no auth required)
    public function getBannedVotesList()
    {
        $bannedPartyList = Vote::with('party')
            ->where('is_banned', true)
            ->orderByDesc('created_at')
            ->get()
            ->map(function($vote) {
                return [
                    'email' => $vote->email,
                    'city' => $vote->city,
                    'symbol' => $vote->party->symbol ?? 'N/A',
                    'created_at' => $vote->created_at->timezone('Asia/Dhaka')->format('d/m/Y h:i A')
                ];
            });

        $bannedYesnoList = YesnoVote::where('is_banned', true)
            ->orderByDesc('created_at')
            ->get()
            ->map(function($vote) {
                return [
                    'email' => $vote->email,
                    'city' => $vote->city,
                    'vote' => $vote->vote,
                    'vote_label' => $vote->vote === 'yes' ? 'হ্যাঁ' : 'না',
                    'created_at' => $vote->created_at->timezone('Asia/Dhaka')->format('d/m/Y h:i A')
                ];
            });

        return response()->json([
            'partyCount' => $bannedPartyList->count(),
            'yesnoCount' => $bannedYesnoList->count(),
            'totalCount' => $bannedPartyList->count() + $bannedYesnoList->count(),
            'partyList' => $bannedPartyList,
            'yesnoList' => $bannedYesnoList
        ]);
    }
}
