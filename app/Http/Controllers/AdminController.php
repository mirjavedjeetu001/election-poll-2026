<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vote;
use App\Models\YesnoVote;
use App\Models\Party;
use App\Models\VoteSetting;

class AdminController extends Controller
{
    // Admin credentials
    private $adminEmail = 'javedmirjeetu.official@gmail.com';
    private $adminPassword = 'admin123';

    public function showLogin()
    {
        if (session('admin_logged_in')) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if ($request->email === $this->adminEmail && $request->password === $this->adminPassword) {
            session(['admin_logged_in' => true]);
            return redirect()->route('admin.dashboard')->with('success', 'লগইন সফল!');
        }

        return back()->with('error', 'ইমেইল বা পাসওয়ার্ড ভুল!');
    }

    public function logout()
    {
        session()->forget('admin_logged_in');
        return redirect()->route('admin.login')->with('success', 'লগআউট সফল!');
    }

    public function dashboard()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $parties = Party::all();
        $totalPartyVotes = Vote::where('is_banned', false)->count();
        $totalYesnoVotes = YesnoVote::where('is_banned', false)->count();
        
        // Party vote stats
        $partyStats = [];
        foreach ($parties as $party) {
            $count = Vote::where('party_id', $party->id)->where('is_banned', false)->count();
            $partyStats[] = [
                'id' => $party->id,
                'name' => $party->name,
                'symbol' => $party->symbol,
                'color' => $party->color,
                'count' => $count,
                'percentage' => $totalPartyVotes > 0 ? round(($count / $totalPartyVotes) * 100, 2) : 0
            ];
        }

        // Yes/No stats
        $yesCount = YesnoVote::where('vote', 'yes')->where('is_banned', false)->count();
        $noCount = YesnoVote::where('vote', 'no')->where('is_banned', false)->count();
        $yesnoStats = [
            'yes' => [
                'count' => $yesCount,
                'percentage' => $totalYesnoVotes > 0 ? round(($yesCount / $totalYesnoVotes) * 100, 2) : 0
            ],
            'no' => [
                'count' => $noCount,
                'percentage' => $totalYesnoVotes > 0 ? round(($noCount / $totalYesnoVotes) * 100, 2) : 0
            ]
        ];

        // District-wise stats
        $districtStats = Vote::where('is_banned', false)->selectRaw('city, COUNT(*) as total')
            ->groupBy('city')
            ->orderByDesc('total')
            ->get();

        // Recent votes
        $recentPartyVotes = Vote::with('party')
            ->orderByDesc('created_at')
            ->limit(50)
            ->get();

        $recentYesnoVotes = YesnoVote::orderByDesc('created_at')
            ->limit(50)
            ->get();

        // Voting times
        $voteStartTime = VoteSetting::get('vote_start_time', '2026-02-09T10:15:00');
        $voteEndTime = VoteSetting::get('vote_end_time', '2026-02-10T15:00:00');

        return view('admin.dashboard', compact(
            'parties',
            'totalPartyVotes',
            'totalYesnoVotes',
            'partyStats',
            'yesnoStats',
            'districtStats',
            'recentPartyVotes',
            'recentYesnoVotes',
            'voteStartTime',
            'voteEndTime'
        ));
    }

    public function voters(Request $request)
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $type = $request->get('type', 'party');
        
        if ($type === 'party') {
            $voters = Vote::with('party')
                ->orderByDesc('created_at')
                ->paginate(50);
        } else {
            $voters = YesnoVote::orderByDesc('created_at')
                ->paginate(50);
        }

        return view('admin.voters', compact('voters', 'type'));
    }

    public function resetVote(Request $request)
    {
        if (!session('admin_logged_in')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $type = $request->type;
        $email = $request->email;
        $phone = $request->phone;

        if ($type === 'party') {
            Vote::where('email', $email)->where('phone', $phone)->delete();
        } else {
            YesnoVote::where('email', $email)->where('phone', $phone)->delete();
        }

        return response()->json(['success' => true, 'message' => 'ভোট রিসেট হয়েছে!']);
    }

    public function updateSettings(Request $request)
    {
        if (!session('admin_logged_in')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $startTime = $request->start_time;
        $endTime = $request->end_time;

        if ($startTime) {
            VoteSetting::set('vote_start_time', $startTime);
        }
        if ($endTime) {
            VoteSetting::set('vote_end_time', $endTime);
        }

        return response()->json([
            'success' => true, 
            'message' => 'সেটিংস আপডেট হয়েছে!',
            'start_time' => VoteSetting::get('vote_start_time'),
            'end_time' => VoteSetting::get('vote_end_time')
        ]);
    }

    public function getSettings()
    {
        return response()->json([
            'start_time' => VoteSetting::get('vote_start_time', '2026-02-09T10:15:00'),
            'end_time' => VoteSetting::get('vote_end_time', '2026-02-10T15:00:00')
        ]);
    }

    public function getStats()
    {
        if (!session('admin_logged_in')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $parties = Party::all();
        $totalPartyVotes = Vote::where('is_banned', false)->count();
        $totalYesnoVotes = YesnoVote::where('is_banned', false)->count();

        $partyStats = [];
        foreach ($parties as $party) {
            $count = Vote::where('party_id', $party->id)->where('is_banned', false)->count();
            $partyStats[$party->id] = [
                'name' => $party->name,
                'symbol' => $party->symbol,
                'count' => $count,
                'percentage' => $totalPartyVotes > 0 ? round(($count / $totalPartyVotes) * 100, 2) : 0
            ];
        }

        $yesCount = YesnoVote::where('vote', 'yes')->where('is_banned', false)->count();
        $noCount = YesnoVote::where('vote', 'no')->where('is_banned', false)->count();

        // District stats
        $districtStats = Vote::where('is_banned', false)->selectRaw('city, COUNT(*) as total')
            ->groupBy('city')
            ->orderByDesc('total')
            ->get();

        // Banned counts
        $bannedPartyVotes = Vote::where('is_banned', true)->count();
        $bannedYesnoVotes = YesnoVote::where('is_banned', true)->count();

        return response()->json([
            'party' => $partyStats,
            'yesno' => [
                'yes' => ['count' => $yesCount, 'percentage' => $totalYesnoVotes > 0 ? round(($yesCount / $totalYesnoVotes) * 100, 2) : 0],
                'no' => ['count' => $noCount, 'percentage' => $totalYesnoVotes > 0 ? round(($noCount / $totalYesnoVotes) * 100, 2) : 0]
            ],
            'totals' => [
                'party' => $totalPartyVotes,
                'yesno' => $totalYesnoVotes,
                'allParty' => $totalPartyVotes + $bannedPartyVotes,
                'allYesno' => $totalYesnoVotes + $bannedYesnoVotes
            ],
            'banned' => [
                'party' => $bannedPartyVotes,
                'yesno' => $bannedYesnoVotes,
                'total' => $bannedPartyVotes + $bannedYesnoVotes
            ],
            'districts' => $districtStats
        ]);
    }

    public function getReportData()
    {
        if (!session('admin_logged_in')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $parties = Party::all();
        $totalPartyVotes = Vote::where('is_banned', false)->count();
        $totalYesnoVotes = YesnoVote::where('is_banned', false)->count();

        $partyStats = [];
        foreach ($parties as $party) {
            $count = Vote::where('party_id', $party->id)->where('is_banned', false)->count();
            $partyStats[] = [
                'id' => $party->id,
                'name' => $party->name,
                'symbol' => $party->symbol,
                'count' => $count,
                'percentage' => $totalPartyVotes > 0 ? round(($count / $totalPartyVotes) * 100, 2) : 0
            ];
        }

        // Sort party stats by count (highest first)
        usort($partyStats, function($a, $b) {
            return $b['count'] - $a['count'];
        });

        $yesCount = YesnoVote::where('vote', 'yes')->where('is_banned', false)->count();
        $noCount = YesnoVote::where('vote', 'no')->where('is_banned', false)->count();

        // YesNo sorted by count
        $yesnoStats = [];
        if ($yesCount >= $noCount) {
            $yesnoStats[] = ['type' => 'yes', 'label' => 'হ্যাঁ', 'icon' => '✅', 'color' => '#22c55e', 'count' => $yesCount, 'percentage' => $totalYesnoVotes > 0 ? round(($yesCount / $totalYesnoVotes) * 100, 2) : 0];
            $yesnoStats[] = ['type' => 'no', 'label' => 'না', 'icon' => '❌', 'color' => '#ef4444', 'count' => $noCount, 'percentage' => $totalYesnoVotes > 0 ? round(($noCount / $totalYesnoVotes) * 100, 2) : 0];
        } else {
            $yesnoStats[] = ['type' => 'no', 'label' => 'না', 'icon' => '❌', 'color' => '#ef4444', 'count' => $noCount, 'percentage' => $totalYesnoVotes > 0 ? round(($noCount / $totalYesnoVotes) * 100, 2) : 0];
            $yesnoStats[] = ['type' => 'yes', 'label' => 'হ্যাঁ', 'icon' => '✅', 'color' => '#22c55e', 'count' => $yesCount, 'percentage' => $totalYesnoVotes > 0 ? round(($yesCount / $totalYesnoVotes) * 100, 2) : 0];
        }

        // District stats for party poll (sorted by total votes)
        $districtPartyStats = Vote::where('is_banned', false)->selectRaw('city, COUNT(*) as total')
            ->groupBy('city')
            ->orderByDesc('total')
            ->get();

        // District stats for yesno poll (sorted by total votes)
        $districtYesnoStats = YesnoVote::where('is_banned', false)->selectRaw('city, COUNT(*) as total')
            ->groupBy('city')
            ->orderByDesc('total')
            ->get();

        // Banned votes count
        $bannedPartyVotes = Vote::where('is_banned', true)->count();
        $bannedYesnoVotes = YesnoVote::where('is_banned', true)->count();

        // Banned votes list with party info
        $bannedPartyList = Vote::with('party')
            ->where('is_banned', true)
            ->orderByDesc('created_at')
            ->get()
            ->map(function($vote) {
                return [
                    'id' => $vote->id,
                    'email' => $vote->email,
                    'phone' => $vote->phone,
                    'city' => $vote->city,
                    'symbol' => $vote->party->symbol ?? 'N/A',
                    'party_name' => $vote->party->name ?? 'N/A',
                    'created_at' => $vote->created_at->timezone('Asia/Dhaka')->format('d/m/Y h:i A')
                ];
            });

        $bannedYesnoList = YesnoVote::where('is_banned', true)
            ->orderByDesc('created_at')
            ->get()
            ->map(function($vote) {
                return [
                    'id' => $vote->id,
                    'email' => $vote->email,
                    'phone' => $vote->phone,
                    'city' => $vote->city,
                    'vote' => $vote->vote,
                    'vote_label' => $vote->vote === 'yes' ? 'হ্যাঁ' : 'না',
                    'created_at' => $vote->created_at->timezone('Asia/Dhaka')->format('d/m/Y h:i A')
                ];
            });

        // Total votes including banned (for display)
        $totalAllPartyVotes = Vote::count();
        $totalAllYesnoVotes = YesnoVote::count();

        return response()->json([
            'parties' => $partyStats,
            'yesnoSorted' => $yesnoStats,
            'yesno' => [
                'yes' => ['count' => $yesCount, 'percentage' => $totalYesnoVotes > 0 ? round(($yesCount / $totalYesnoVotes) * 100, 2) : 0],
                'no' => ['count' => $noCount, 'percentage' => $totalYesnoVotes > 0 ? round(($noCount / $totalYesnoVotes) * 100, 2) : 0]
            ],
            'totals' => [
                'party' => $totalPartyVotes,
                'yesno' => $totalYesnoVotes,
                'grand' => $totalPartyVotes + $totalYesnoVotes,
                'allParty' => $totalAllPartyVotes,
                'allYesno' => $totalAllYesnoVotes,
                'allGrand' => $totalAllPartyVotes + $totalAllYesnoVotes
            ],
            'banned' => [
                'partyCount' => $bannedPartyVotes,
                'yesnoCount' => $bannedYesnoVotes,
                'totalCount' => $bannedPartyVotes + $bannedYesnoVotes,
                'partyList' => $bannedPartyList,
                'yesnoList' => $bannedYesnoList
            ],
            'districtParty' => $districtPartyStats,
            'districtYesno' => $districtYesnoStats,
            'generatedAt' => now()->format('d/m/Y H:i:s')
        ]);
    }

    public function banVote(Request $request)
    {
        if (!session('admin_logged_in')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $type = $request->type;
        $id = $request->id;

        if ($type === 'party') {
            $vote = Vote::find($id);
        } else {
            $vote = YesnoVote::find($id);
        }

        if ($vote) {
            $vote->is_banned = true;
            $vote->save();
            return response()->json(['success' => true, 'message' => 'ভোট বাতিল করা হয়েছে!']);
        }

        return response()->json(['success' => false, 'message' => 'ভোট পাওয়া যায়নি!']);
    }

    public function unbanVote(Request $request)
    {
        if (!session('admin_logged_in')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $type = $request->type;
        $id = $request->id;

        if ($type === 'party') {
            $vote = Vote::find($id);
        } else {
            $vote = YesnoVote::find($id);
        }

        if ($vote) {
            $vote->is_banned = false;
            $vote->save();
            return response()->json(['success' => true, 'message' => 'ভোট পুনরায় সক্রিয় করা হয়েছে!']);
        }

        return response()->json(['success' => false, 'message' => 'ভোট পাওয়া যায়নি!']);
    }

    // Auto-ban votes with invalid email domains
    public function autoBanInvalidEmails()
    {
        if (!session('admin_logged_in')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $bannedCount = 0;
        $invalidEmails = [];

        // Popular valid email domains
        $validDomains = [
            'gmail.com', 'yahoo.com', 'outlook.com', 'hotmail.com', 'live.com',
            'icloud.com', 'me.com', 'mac.com', 'aol.com', 'protonmail.com',
            'zoho.com', 'yandex.com', 'mail.com', 'gmx.com', 'inbox.com',
            'yahoo.co.uk', 'yahoo.co.in', 'outlook.co.uk', 'hotmail.co.uk',
            'edu.bd', 'ac.bd', 'gov.bd', 'org.bd', 'net.bd', 'com.bd'
        ];

        // Check party votes
        $partyVotes = Vote::where('is_banned', false)->get();
        foreach ($partyVotes as $vote) {
            $email = strtolower($vote->email);
            $domain = substr(strrchr($email, "@"), 1);
            
            $isValid = false;
            
            // Check if popular domain
            if (in_array($domain, $validDomains) || 
                str_ends_with($domain, '.edu') || 
                str_ends_with($domain, '.gov') || 
                str_ends_with($domain, '.ac.bd') ||
                str_ends_with($domain, '.edu.bd')) {
                $isValid = true;
            } else {
                // Check DNS MX record
                if (checkdnsrr($domain, 'MX') || checkdnsrr($domain, 'A')) {
                    $isValid = true;
                }
            }
            
            if (!$isValid) {
                $vote->is_banned = true;
                $vote->save();
                $bannedCount++;
                $invalidEmails[] = ['type' => 'party', 'email' => $vote->email, 'symbol' => $vote->party->symbol ?? 'N/A'];
            }
        }

        // Check yesno votes
        $yesnoVotes = YesnoVote::where('is_banned', false)->get();
        foreach ($yesnoVotes as $vote) {
            $email = strtolower($vote->email);
            $domain = substr(strrchr($email, "@"), 1);
            
            $isValid = false;
            
            if (in_array($domain, $validDomains) || 
                str_ends_with($domain, '.edu') || 
                str_ends_with($domain, '.gov') || 
                str_ends_with($domain, '.ac.bd') ||
                str_ends_with($domain, '.edu.bd')) {
                $isValid = true;
            } else {
                if (checkdnsrr($domain, 'MX') || checkdnsrr($domain, 'A')) {
                    $isValid = true;
                }
            }
            
            if (!$isValid) {
                $vote->is_banned = true;
                $vote->save();
                $bannedCount++;
                $invalidEmails[] = ['type' => 'yesno', 'email' => $vote->email, 'vote' => $vote->vote];
            }
        }

        return response()->json([
            'success' => true,
            'banned_count' => $bannedCount,
            'invalid_emails' => $invalidEmails,
            'message' => $bannedCount . ' টি ভুল ইমেইলের ভোট বাতিল করা হয়েছে!'
        ]);
    }
}
