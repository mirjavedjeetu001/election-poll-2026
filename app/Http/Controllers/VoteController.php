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
        $parties = Party::orderBy('vote_count', 'desc')->get();
        $totalPartyVotes = Vote::count();
        $totalYesnoVotes = YesnoVote::count();
        $yesVotes = YesnoVote::where('vote', 'yes')->count();
        $noVotes = YesnoVote::where('vote', 'no')->count();
        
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
            $partyWinner = Party::orderBy('vote_count', 'desc')->first();
            $yesnoWinner = $yesVotes > $noVotes ? 'yes' : ($noVotes > $yesVotes ? 'no' : 'tie');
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
        $parties = Party::orderBy('vote_count', 'desc')->get();
        $totalPartyVotes = Vote::count();
        $yesVotes = YesnoVote::where('vote', 'yes')->count();
        $noVotes = YesnoVote::where('vote', 'no')->count();
        $totalYesnoVotes = $yesVotes + $noVotes;
        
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
            $partyWinner = Party::orderBy('vote_count', 'desc')->first();
            $yesnoWinner = $yesVotes > $noVotes ? 'yes' : ($noVotes > $yesVotes ? 'no' : 'tie');
        }

        return response()->json([
            'parties' => $parties,
            'total_party_votes' => $totalPartyVotes,
            'yes_votes' => $yesVotes,
            'no_votes' => $noVotes,
            'total_yesno_votes' => $totalYesnoVotes,
            'voting_status' => $votingStatus,
            'party_winner' => $partyWinner,
            'yesno_winner' => $yesnoWinner
        ]);
    }

    public function checkVoteStatus(Request $request)
    {
        $deviceFingerprint = $request->device_fingerprint;
        $hasVotedParty = Vote::where('device_fingerprint', $deviceFingerprint . '_party')->exists();
        $hasVotedYesno = YesnoVote::where('device_fingerprint', $deviceFingerprint . '_yesno')->exists();
        
        return response()->json([
            'has_voted_party' => $hasVotedParty,
            'has_voted_yesno' => $hasVotedYesno
        ]);
    }

    // লোকেশন ওয়াইজ ভোট স্ট্যাটস
    public function getLocationStats()
    {
        $parties = Party::all();
        
        // এলাকা ওয়াইজ মার্কা ভোট
        $locationPartyVotes = Vote::select('region', 'party_id', DB::raw('count(*) as vote_count'))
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
        
        // গণভোট লোকেশন স্ট্যাটস
        $locationYesnoVotes = YesnoVote::select('region', 'vote', DB::raw('count(*) as vote_count'))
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
}
