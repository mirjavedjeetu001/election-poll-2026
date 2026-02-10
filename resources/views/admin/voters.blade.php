<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ভোটার লিস্ট - BD Election 2026</title>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@400;500;600;700&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Noto Sans Bengali', sans-serif;
            background: linear-gradient(135deg, #0a0a1a 0%, #1a1a3e 50%, #0d0d2b 100%);
            min-height: 100vh;
            color: #fff;
        }
        .header {
            background: rgba(20, 20, 50, 0.95);
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid rgba(255, 215, 0, 0.2);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .header h1 {
            color: #ffd700;
            font-size: 1.3rem;
        }
        .header-actions {
            display: flex;
            gap: 15px;
            align-items: center;
        }
        .header-actions a {
            color: #aaa;
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 8px;
            transition: all 0.3s;
        }
        .header-actions a:hover {
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
        }
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 30px;
        }
        .section {
            background: rgba(20, 20, 50, 0.8);
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 25px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .section-title {
            color: #ffd700;
            font-size: 1.2rem;
            margin-bottom: 20px;
        }
        .tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }
        .tab {
            padding: 10px 20px;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.05);
            color: #aaa;
            text-decoration: none;
            transition: all 0.3s;
        }
        .tab.active {
            background: rgba(255, 215, 0, 0.2);
            color: #ffd700;
        }
        .tab:hover {
            background: rgba(255, 255, 255, 0.1);
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        th {
            background: rgba(255, 215, 0, 0.1);
            color: #ffd700;
            font-weight: 600;
        }
        tr:hover {
            background: rgba(255, 255, 255, 0.05);
        }
        .badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        .badge-yes { background: rgba(34, 197, 94, 0.2); color: #22c55e; }
        .badge-no { background: rgba(239, 68, 68, 0.2); color: #ef4444; }
        .badge-party { background: rgba(255, 215, 0, 0.2); color: #ffd700; }
        .pagination {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin-top: 20px;
            flex-wrap: wrap;
        }
        .pagination a, .pagination span {
            padding: 8px 15px;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.05);
            color: #aaa;
            text-decoration: none;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .pagination a:hover {
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
        }
        .pagination .active span, .pagination [aria-current="page"] span {
            background: rgba(255, 215, 0, 0.2);
            color: #ffd700;
            border-color: rgba(255, 215, 0, 0.5);
        }
        .pagination svg {
            width: 16px;
            height: 16px;
        }
        .pagination nav {
            display: flex;
            gap: 5px;
            flex-wrap: wrap;
            justify-content: center;
        }
        .pagination nav > div {
            display: flex;
            gap: 5px;
            flex-wrap: wrap;
            justify-content: center;
        }
        .pagination nav > div > span, .pagination nav > div > a {
            padding: 8px 12px;
            border-radius: 6px;
            background: rgba(255, 255, 255, 0.05);
            color: #aaa;
            text-decoration: none;
            border: 1px solid rgba(255, 255, 255, 0.1);
            display: inline-flex;
            align-items: center;
        }
        .pagination nav > div > span[aria-current="page"] > span {
            background: rgba(255, 215, 0, 0.2) !important;
            color: #ffd700 !important;
        }
        .pagination nav > div:first-child {
            display: none;
        }
        .reset-btn {
            background: rgba(239, 68, 68, 0.2);
            border: 1px solid rgba(239, 68, 68, 0.5);
            color: #ef4444;
            padding: 5px 10px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.8rem;
            font-family: inherit;
        }
        .reset-btn:hover {
            background: rgba(239, 68, 68, 0.3);
        }
        .ban-btn {
            background: rgba(249, 115, 22, 0.2);
            border: 1px solid rgba(249, 115, 22, 0.5);
            color: #f97316;
            padding: 5px 10px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.8rem;
            font-family: inherit;
            margin-right: 5px;
        }
        .ban-btn:hover {
            background: rgba(249, 115, 22, 0.3);
        }
        .unban-btn {
            background: rgba(34, 197, 94, 0.2);
            border: 1px solid rgba(34, 197, 94, 0.5);
            color: #22c55e;
            padding: 5px 10px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.8rem;
            font-family: inherit;
            margin-right: 5px;
        }
        .unban-btn:hover {
            background: rgba(34, 197, 94, 0.3);
        }
        .badge-banned {
            background: rgba(239, 68, 68, 0.3);
            color: #ef4444;
            padding: 3px 8px;
            border-radius: 5px;
            font-size: 0.75rem;
            margin-left: 5px;
        }
        tr.banned-row {
            background: rgba(239, 68, 68, 0.05) !important;
            opacity: 0.7;
        }
        .search-box {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }
        .search-box input {
            flex: 1;
            padding: 12px 15px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.05);
            color: #fff;
            font-family: inherit;
        }
        .search-box input:focus {
            outline: none;
            border-color: #ffd700;
        }
        .search-box button {
            padding: 12px 25px;
            background: rgba(255, 215, 0, 0.2);
            border: 1px solid rgba(255, 215, 0, 0.5);
            color: #ffd700;
            border-radius: 8px;
            cursor: pointer;
            font-family: inherit;
        }
        .total-count {
            background: rgba(255, 215, 0, 0.1);
            padding: 10px 20px;
            border-radius: 8px;
            display: inline-block;
            margin-bottom: 20px;
            color: #ffd700;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>👥 ভোটার লিস্ট</h1>
        <div class="header-actions">
            <a href="{{ route('admin.dashboard') }}">📊 ড্যাশবোর্ড</a>
            <a href="/" target="_blank">🌐 সাইট দেখুন</a>
            <a href="{{ route('admin.logout') }}">🚪 লগআউট</a>
        </div>
    </div>

    <div class="container">
        <div class="section">
            <h2 class="section-title">📋 সকল ভোটার</h2>
            
            <div class="tabs">
                <a href="{{ route('admin.voters', ['type' => 'party']) }}" class="tab {{ $type === 'party' ? 'active' : '' }}">🗳️ মার্কা ভোট</a>
                <a href="{{ route('admin.voters', ['type' => 'yesno']) }}" class="tab {{ $type === 'yesno' ? 'active' : '' }}">📊 গণভোট</a>
            </div>

            <div class="total-count">
                মোট: {{ $voters->total() }} জন
            </div>

            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        @if($type === 'party')
                            <th>মার্কা</th>
                        @else
                            <th>ভোট</th>
                        @endif
                        <th>ফোন</th>
                        <th>ইমেইল</th>
                        <th>জেলা</th>
                        <th>Device ID</th>
                        <th>সময়</th>
                        <th>অ্যাকশন</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($voters as $index => $vote)
                    <tr class="{{ $vote->is_banned ? 'banned-row' : '' }}">
                        <td>{{ ($voters->currentPage() - 1) * $voters->perPage() + $index + 1 }}</td>
                        @if($type === 'party')
                            <td>
                                <span class="badge badge-party">{{ $vote->party->symbol ?? 'N/A' }}</span>
                                @if($vote->is_banned)
                                    <span class="badge-banned">বাতিল</span>
                                @endif
                            </td>
                        @else
                            <td>
                                @if($vote->vote === 'yes')
                                    <span class="badge badge-yes">✅ হ্যাঁ</span>
                                @else
                                    <span class="badge badge-no">❌ না</span>
                                @endif
                                @if($vote->is_banned)
                                    <span class="badge-banned">বাতিল</span>
                                @endif
                            </td>
                        @endif
                        <td>{{ $vote->phone }}</td>
                        <td>{{ $vote->email }}</td>
                        <td>{{ $vote->city }}</td>
                        <td style="font-size: 0.75rem; color: #666;">{{ substr($vote->device_fingerprint, 0, 15) }}...</td>
                        <td>{{ $vote->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            @if($vote->is_banned)
                                <button class="unban-btn" onclick="unbanVote('{{ $type }}', {{ $vote->id }})">
                                    ✅ সক্রিয়
                                </button>
                            @else
                                <button class="ban-btn" onclick="banVote('{{ $type }}', {{ $vote->id }})">
                                    ⛔ বাতিল
                                </button>
                            @endif
                            <button class="reset-btn" onclick="resetVote('{{ $type }}', '{{ $vote->email }}', '{{ $vote->phone }}')">
                                🗑️ রিসেট
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="pagination">
                {{ $voters->appends(['type' => $type])->links() }}
            </div>
        </div>
    </div>

    <script>
        async function banVote(type, id) {
            if (!confirm('আপনি কি নিশ্চিত এই ভোট বাতিল করতে চান? বাতিল ভোট গণনায় আসবে না।')) {
                return;
            }

            try {
                const response = await fetch('/admin/ban-vote', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ type, id })
                });

                const data = await response.json();
                
                if (data.success) {
                    alert('ভোট বাতিল করা হয়েছে!');
                    location.reload();
                } else {
                    alert('বাতিল করা ব্যর্থ!');
                }
            } catch (error) {
                console.error('Error:', error);
                alert('একটি সমস্যা হয়েছে!');
            }
        }

        async function unbanVote(type, id) {
            if (!confirm('আপনি কি নিশ্চিত এই ভোট আবার সক্রিয় করতে চান?')) {
                return;
            }

            try {
                const response = await fetch('/admin/unban-vote', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ type, id })
                });

                const data = await response.json();
                
                if (data.success) {
                    alert('ভোট সক্রিয় করা হয়েছে!');
                    location.reload();
                } else {
                    alert('সক্রিয় করা ব্যর্থ!');
                }
            } catch (error) {
                console.error('Error:', error);
                alert('একটি সমস্যা হয়েছে!');
            }
        }

        async function resetVote(type, email, phone) {
            if (!confirm('আপনি কি নিশ্চিত এই ভোট রিসেট করতে চান?')) {
                return;
            }

            try {
                const response = await fetch('/admin/reset-vote', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ type, email, phone })
                });

                const data = await response.json();
                
                if (data.success) {
                    alert('ভোট রিসেট সফল!');
                    location.reload();
                } else {
                    alert('রিসেট ব্যর্থ!');
                }
            } catch (error) {
                console.error('Error:', error);
                alert('একটি সমস্যা হয়েছে!');
            }
        }
    </script>
</body>
</html>
