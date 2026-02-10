<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>অ্যাডমিন ড্যাশবোর্ড - BD Election 2026</title>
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
            flex-wrap: wrap;
            gap: 10px;
        }
        .header h1 {
            color: #ffd700;
            font-size: 1.3rem;
        }
        .header-actions {
            display: flex;
            gap: 15px;
            align-items: center;
            flex-wrap: wrap;
        }
        .header-actions a, .header-actions button {
            color: #aaa;
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 8px;
            transition: all 0.3s;
            background: none;
            border: none;
            cursor: pointer;
            font-family: inherit;
            font-size: 0.9rem;
        }
        .header-actions a:hover, .header-actions button:hover {
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
        }
        .logout-btn {
            background: rgba(239, 68, 68, 0.2) !important;
            border: 1px solid rgba(239, 68, 68, 0.5) !important;
            color: #ef4444 !important;
        }
        .download-btn {
            background: rgba(34, 197, 94, 0.2) !important;
            border: 1px solid rgba(34, 197, 94, 0.5) !important;
            color: #22c55e !important;
        }
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 30px;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: rgba(20, 20, 50, 0.8);
            border-radius: 15px;
            padding: 25px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .stat-card h3 {
            color: #888;
            font-size: 0.9rem;
            margin-bottom: 10px;
        }
        .stat-value {
            font-size: 2.2rem;
            font-weight: 700;
            color: #ffd700;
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
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .settings-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }
        .setting-item {
            background: rgba(255, 255, 255, 0.05);
            padding: 20px;
            border-radius: 12px;
        }
        .setting-item label {
            display: block;
            color: #aaa;
            margin-bottom: 10px;
            font-size: 0.9rem;
        }
        .setting-item input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            background: rgba(0, 0, 0, 0.3);
            color: #fff;
            font-family: inherit;
            font-size: 1rem;
        }
        .setting-item input:focus {
            outline: none;
            border-color: #ffd700;
        }
        .btn-primary {
            background: rgba(255, 215, 0, 0.2);
            border: 1px solid rgba(255, 215, 0, 0.5);
            color: #ffd700;
            padding: 12px 25px;
            border-radius: 8px;
            cursor: pointer;
            font-family: inherit;
            font-size: 1rem;
            margin-top: 15px;
            transition: all 0.3s;
        }
        .btn-primary:hover {
            background: rgba(255, 215, 0, 0.3);
        }
        .btn-danger {
            background: rgba(239, 68, 68, 0.2);
            border: 1px solid rgba(239, 68, 68, 0.5);
            color: #ef4444;
        }
        .btn-success {
            background: rgba(34, 197, 94, 0.2);
            border: 1px solid rgba(34, 197, 94, 0.5);
            color: #22c55e;
        }
        .party-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }
        .party-stat-item {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 12px;
            padding: 20px;
            text-align: center;
        }
        .party-icon {
            font-size: 50px;
            margin-bottom: 10px;
        }
        .party-name {
            color: #ffd700;
            font-size: 1.1rem;
            margin-bottom: 10px;
        }
        .party-count {
            font-size: 2rem;
            font-weight: 700;
            color: #fff;
        }
        .party-percent {
            font-size: 1.2rem;
            color: #22c55e;
        }
        .progress-bar {
            height: 8px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 4px;
            margin-top: 10px;
            overflow: hidden;
        }
        .progress-fill {
            height: 100%;
            border-radius: 4px;
            transition: width 0.5s;
        }
        .yesno-stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }
        .yes-stat { border-left: 4px solid #22c55e; }
        .no-stat { border-left: 4px solid #ef4444; }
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
            cursor: pointer;
            border: none;
            font-family: inherit;
            transition: all 0.3s;
        }
        .tab.active {
            background: rgba(255, 215, 0, 0.2);
            color: #ffd700;
        }
        .district-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 10px;
            max-height: 400px;
            overflow-y: auto;
        }
        .district-item {
            background: rgba(255, 255, 255, 0.05);
            padding: 12px;
            border-radius: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .district-name {
            color: #fff;
            font-size: 0.9rem;
        }
        .district-count {
            color: #ffd700;
            font-weight: 600;
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
        .live-indicator {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            color: #22c55e;
            font-size: 0.85rem;
        }
        .live-dot {
            width: 8px;
            height: 8px;
            background: #22c55e;
            border-radius: 50%;
            animation: pulse 1.5s infinite;
        }
        .toast {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: rgba(34, 197, 94, 0.9);
            color: #fff;
            padding: 15px 25px;
            border-radius: 10px;
            z-index: 1000;
            display: none;
        }
        .toast.error {
            background: rgba(239, 68, 68, 0.9);
        }
        .current-time-display {
            background: rgba(255, 215, 0, 0.1);
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }
        .time-info {
            display: flex;
            gap: 30px;
            flex-wrap: wrap;
        }
        .time-info span {
            color: #aaa;
        }
        .time-info strong {
            color: #ffd700;
        }
        .status-badge {
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: 600;
        }
        .status-active {
            background: rgba(34, 197, 94, 0.2);
            color: #22c55e;
        }
        .status-pending {
            background: rgba(251, 191, 36, 0.2);
            color: #fbbf24;
        }
        .status-ended {
            background: rgba(239, 68, 68, 0.2);
            color: #ef4444;
        }
        /* Report Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            z-index: 1000;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .modal.active {
            display: flex;
        }
        .modal-content {
            background: linear-gradient(135deg, #0a0a1a 0%, #1a1a3e 100%);
            border-radius: 20px;
            padding: 30px;
            max-width: 900px;
            width: 100%;
            max-height: 90vh;
            overflow-y: auto;
            border: 2px solid rgba(255, 215, 0, 0.3);
        }
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }
        .modal-header h2 {
            color: #ffd700;
            font-size: 1.5rem;
        }
        .modal-close {
            background: none;
            border: none;
            color: #fff;
            font-size: 1.5rem;
            cursor: pointer;
        }
        #reportContainer {
            background: linear-gradient(135deg, #0a0a1a 0%, #1a1a3e 100%);
            padding: 30px;
            border-radius: 15px;
        }
        .report-header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid rgba(255, 215, 0, 0.3);
        }
        .report-header h1 {
            color: #ffd700;
            font-size: 1.8rem;
            margin-bottom: 10px;
        }
        .report-header p {
            color: #aaa;
        }
        .report-section {
            margin-bottom: 25px;
        }
        .report-section h3 {
            color: #ffd700;
            margin-bottom: 15px;
            font-size: 1.2rem;
        }
        .report-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }
        .report-item {
            background: rgba(255, 255, 255, 0.05);
            padding: 15px;
            border-radius: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .report-item-name {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .report-item-value {
            text-align: right;
        }
        .report-item-value .count {
            font-size: 1.5rem;
            font-weight: 700;
            color: #fff;
        }
        .report-item-value .percent {
            color: #22c55e;
        }
        .report-footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: #888;
            font-size: 0.9rem;
        }
        .report-district-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
            gap: 10px;
            max-height: 300px;
            overflow-y: auto;
            padding: 10px;
            background: rgba(0, 0, 0, 0.2);
            border-radius: 10px;
        }
        .report-district-item {
            background: rgba(255, 255, 255, 0.05);
            padding: 10px 12px;
            border-radius: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-left: 3px solid #ffd700;
        }
        .report-district-item .name {
            color: #fff;
            font-size: 0.85rem;
        }
        .report-district-item .count {
            color: #ffd700;
            font-weight: 600;
            font-size: 0.9rem;
        }
        .winner-badge {
            background: rgba(34, 197, 94, 0.3);
            color: #22c55e;
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 0.7rem;
            margin-left: 5px;
        }
        @media (max-width: 768px) {
            .container { padding: 15px; }
            .header { padding: 15px; }
            .stat-value { font-size: 1.8rem; }
            .report-grid { grid-template-columns: 1fr; }
            .report-district-grid { grid-template-columns: repeat(2, 1fr); }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🗳️ অ্যাডমিন ড্যাশবোর্ড</h1>
        <div class="header-actions">
            <span class="live-indicator"><span class="live-dot"></span> লাইভ</span>
            <button class="download-btn" onclick="showReportModal()">📥 রিপোর্ট ডাউনলোড</button>
            <a href="{{ route('admin.voters') }}">👥 ভোটার লিস্ট</a>
            <a href="/" target="_blank">🌐 সাইট দেখুন</a>
            <a href="{{ route('admin.logout') }}" class="logout-btn">🚪 লগআউট</a>
        </div>
    </div>

    <div class="container">
        <!-- Voting Time Settings -->
        <div class="section">
            <h2 class="section-title">⏰ ভোটিং সময় নিয়ন্ত্রণ</h2>
            
            <div class="current-time-display">
                <div class="time-info">
                    <div>
                        <span>শুরু: </span>
                        <strong id="displayStartTime">{{ \Carbon\Carbon::parse($voteStartTime)->format('d/m/Y h:i A') }}</strong>
                    </div>
                    <div>
                        <span>শেষ: </span>
                        <strong id="displayEndTime">{{ \Carbon\Carbon::parse($voteEndTime)->format('d/m/Y h:i A') }}</strong>
                    </div>
                </div>
                <span class="status-badge" id="votingStatus">চেক করা হচ্ছে...</span>
            </div>
            
            <div class="settings-grid">
                <div class="setting-item">
                    <label>🕐 ভোট শুরুর সময়</label>
                    <input type="datetime-local" id="startTime" value="{{ $voteStartTime }}">
                </div>
                <div class="setting-item">
                    <label>🕐 ভোট শেষের সময়</label>
                    <input type="datetime-local" id="endTime" value="{{ $voteEndTime }}">
                </div>
            </div>
            
            <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                <button class="btn-primary" onclick="updateSettings()">💾 সময় আপডেট করুন</button>
                <button class="btn-primary btn-success" onclick="startVotingNow()">▶️ এখনই শুরু করুন</button>
                <button class="btn-primary btn-danger" onclick="endVotingNow()">⏹️ এখনই বন্ধ করুন</button>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <h3>🗳️ মোট মার্কা ভোট</h3>
                <div class="stat-value" id="totalPartyVotes">{{ number_format($totalPartyVotes) }}</div>
            </div>
            <div class="stat-card">
                <h3>📊 মোট গণভোট</h3>
                <div class="stat-value" id="totalYesnoVotes">{{ number_format($totalYesnoVotes) }}</div>
            </div>
            <div class="stat-card">
                <h3>📍 মোট জেলা</h3>
                <div class="stat-value" id="totalDistricts">{{ $districtStats->count() }}</div>
            </div>
            <div class="stat-card">
                <h3>📈 মোট ভোট</h3>
                <div class="stat-value" id="grandTotal">{{ number_format($totalPartyVotes + $totalYesnoVotes) }}</div>
            </div>
            <div class="stat-card" style="border-color: rgba(239, 68, 68, 0.3);">
                <h3 style="color: #ef4444;">⛔ বাতিল ভোট</h3>
                <div class="stat-value" id="bannedTotal" style="color: #ef4444;">0</div>
            </div>
        </div>

        <!-- Party Vote Stats -->
        <div class="section">
            <h2 class="section-title">🌾 মার্কা জরিপ ফলাফল</h2>
            <div class="party-stats" id="partyStatsContainer">
                @foreach($partyStats as $stat)
                <div class="party-stat-item" data-party-id="{{ $stat['id'] }}">
                    <div class="party-icon">
                        @if($stat['id'] == 1)
                            🌾
                        @elseif($stat['id'] == 2)
                            ⚖️
                        @else
                            🗳️
                        @endif
                    </div>
                    <div class="party-name">{{ $stat['symbol'] }}</div>
                    <div class="party-count">{{ number_format($stat['count']) }}</div>
                    <div class="party-percent">{{ $stat['percentage'] }}%</div>
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: {{ $stat['percentage'] }}%; background: {{ $stat['color'] }};"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Yes/No Vote Stats -->
        <div class="section">
            <h2 class="section-title">📊 গণভোট ফলাফল (জুলাই সনদ বাস্তবায়ন চান?)</h2>
            <div class="yesno-stats">
                <div class="party-stat-item yes-stat">
                    <div class="party-icon">✅</div>
                    <div class="party-name">হ্যাঁ</div>
                    <div class="party-count" id="yesCount">{{ number_format($yesnoStats['yes']['count']) }}</div>
                    <div class="party-percent" id="yesPercent">{{ $yesnoStats['yes']['percentage'] }}%</div>
                    <div class="progress-bar">
                        <div class="progress-fill" id="yesProgress" style="width: {{ $yesnoStats['yes']['percentage'] }}%; background: #22c55e;"></div>
                    </div>
                </div>
                <div class="party-stat-item no-stat">
                    <div class="party-icon">❌</div>
                    <div class="party-name">না</div>
                    <div class="party-count" id="noCount">{{ number_format($yesnoStats['no']['count']) }}</div>
                    <div class="party-percent" id="noPercent">{{ $yesnoStats['no']['percentage'] }}%</div>
                    <div class="progress-bar">
                        <div class="progress-fill" id="noProgress" style="width: {{ $yesnoStats['no']['percentage'] }}%; background: #ef4444;"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- District Stats -->
        <div class="section">
            <h2 class="section-title">📍 জেলাভিত্তিক ভোট (মার্কা জরিপ)</h2>
            <div class="district-grid" id="districtGrid">
                @foreach($districtStats as $district)
                <div class="district-item">
                    <span class="district-name">{{ $district->city ?: 'অজানা' }}</span>
                    <span class="district-count">{{ $district->total }}</span>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Recent Votes Tables -->
        <div class="section">
            <h2 class="section-title">📋 সাম্প্রতিক ভোট</h2>
            <div class="tabs">
                <button class="tab active" onclick="showTab('party')">মার্কা ভোট</button>
                <button class="tab" onclick="showTab('yesno')">গণভোট</button>
            </div>

            <div id="partyTab">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>মার্কা</th>
                            <th>ফোন</th>
                            <th>ইমেইল</th>
                            <th>জেলা</th>
                            <th>সময়</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentPartyVotes as $index => $vote)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><span class="badge badge-party">{{ $vote->party->symbol ?? 'N/A' }}</span></td>
                            <td>{{ substr($vote->phone, 0, 5) }}****</td>
                            <td>{{ substr($vote->email, 0, 3) }}***</td>
                            <td>{{ $vote->city }}</td>
                            <td>{{ $vote->created_at->diffForHumans() }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div id="yesnoTab" style="display: none;">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>ভোট</th>
                            <th>ফোন</th>
                            <th>ইমেইল</th>
                            <th>জেলা</th>
                            <th>সময়</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentYesnoVotes as $index => $vote)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                @if($vote->vote === 'yes')
                                    <span class="badge badge-yes">✅ হ্যাঁ</span>
                                @else
                                    <span class="badge badge-no">❌ না</span>
                                @endif
                            </td>
                            <td>{{ substr($vote->phone, 0, 5) }}****</td>
                            <td>{{ substr($vote->email, 0, 3) }}***</td>
                            <td>{{ $vote->city }}</td>
                            <td>{{ $vote->created_at->diffForHumans() }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Report Modal -->
    <div class="modal" id="reportModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>📊 ভোট রিপোর্ট</h2>
                <button class="modal-close" onclick="closeReportModal()">✕</button>
            </div>
            
            <div id="reportContainer">
                <div class="report-header">
                    <h1>🗳️ BD Election 2026</h1>
                    <h2 style="color: #ffd700; margin-bottom: 10px;">জনমত জরিপ ফলাফল</h2>
                    <p id="reportGeneratedAt"></p>
                    <p style="font-size: 0.75rem; color: #888; margin-top: 10px; font-style: italic;">এটি একটি অনানুষ্ঠানিক জনমত জরিপ। এই জরিপের ফলাফল প্রকৃত নির্বাচন ফলাফলের সাথে সম্পর্কিত নয়।</p>
                </div>
                
                <div class="report-section">
                    <h3>🌾 মার্কা জরিপ</h3>
                    <div class="report-grid" id="reportPartyStats">
                        <!-- Dynamic content -->
                    </div>
                </div>
                
                <div class="report-section">
                    <h3>📊 গণভোট: জুলাই সনদ বাস্তবায়ন চান?</h3>
                    <div class="report-grid" id="reportYesnoStats">
                        <!-- Dynamic content -->
                    </div>
                </div>

                <div class="report-section">
                    <h3>📍 জেলাভিত্তিক মার্কা ভোট</h3>
                    <div class="report-district-grid" id="reportDistrictParty">
                        <!-- Dynamic content -->
                    </div>
                </div>

                <div class="report-section">
                    <h3>📍 জেলাভিত্তিক গণভোট</h3>
                    <div class="report-district-grid" id="reportDistrictYesno">
                        <!-- Dynamic content -->
                    </div>
                </div>
                
                <div class="report-section">
                    <h3>📈 সারসংক্ষেপ</h3>
                    <div class="report-grid" id="reportTotals">
                        <!-- Dynamic content -->
                    </div>
                </div>

                <div class="report-section" id="reportBannedSection" style="display: none;">
                    <h3 style="color: #ef4444;">⛔ বাতিল ভোট তালিকা</h3>
                    <div id="reportBannedSummary" style="margin-bottom: 15px;"></div>
                    <div id="reportBannedPartyList"></div>
                    <div id="reportBannedYesnoList" style="margin-top: 15px;"></div>
                </div>
                
                <div class="report-wish" style="background: rgba(255, 215, 0, 0.1); padding: 20px; border-radius: 10px; margin-bottom: 20px; text-align: center;">
                    <p style="color: #ffd700; font-size: 1rem; margin-bottom: 10px;">সবার প্রতি শুভকামনা - সততা, ন্যায়বিচার ও জনগণের কল্যাণে সব দল মিলে মিশে কাজ করুক — এটাই আমাদের প্রত্যাশা।</p>
                    <p style="color: #22c55e; font-size: 1.2rem; font-weight: 700;">🗳️ ১২ তারিখে সবাই জাতীয় নির্বাচনে অংশ নিন! 🗳️</p>
                </div>
                
                <div class="report-footer">
                    <p>Developed By Mir Javed Jeetu</p>
                    <p>election.metasoftinfo.com</p>
                </div>
            </div>
            
            <div style="text-align: center; margin-top: 20px; display: flex; gap: 10px; justify-content: center; flex-wrap: wrap;">
                <button class="btn-primary btn-success" onclick="downloadReport()">📥 ফলাফল রিপোর্ট ডাউনলোড</button>
                <button class="btn-primary" style="background: rgba(239, 68, 68, 0.2); border-color: rgba(239, 68, 68, 0.5); color: #ef4444;" onclick="downloadBannedReport()">⛔ বাতিল ভোট রিপোর্ট ডাউনলোড</button>
                <button class="btn-primary" style="background: rgba(251, 146, 60, 0.2); border-color: rgba(251, 146, 60, 0.5); color: #fb923c;" onclick="autoBanInvalidEmails()">🔍 অবৈধ ইমেইল ভোট বাতিল</button>
            </div>
        </div>
    </div>

    <div class="toast" id="toast"></div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

        function showToast(message, isError = false) {
            const toast = document.getElementById('toast');
            toast.textContent = message;
            toast.className = 'toast' + (isError ? ' error' : '');
            toast.style.display = 'block';
            setTimeout(() => toast.style.display = 'none', 3000);
        }

        function showTab(tab) {
            document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
            event.target.classList.add('active');
            document.getElementById('partyTab').style.display = tab === 'party' ? 'block' : 'none';
            document.getElementById('yesnoTab').style.display = tab === 'yesno' ? 'block' : 'none';
        }

        async function updateSettings() {
            const startTime = document.getElementById('startTime').value;
            const endTime = document.getElementById('endTime').value;

            try {
                const response = await fetch('/admin/update-settings', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ start_time: startTime, end_time: endTime })
                });

                const data = await response.json();
                if (data.success) {
                    showToast('✅ সময় আপডেট হয়েছে!');
                    updateTimeDisplay();
                } else {
                    showToast('❌ আপডেট ব্যর্থ!', true);
                }
            } catch (error) {
                showToast('❌ একটি সমস্যা হয়েছে!', true);
            }
        }

        function startVotingNow() {
            if (confirm('এখনই ভোটিং শুরু করতে চান?')) {
                const now = new Date();
                now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
                document.getElementById('startTime').value = now.toISOString().slice(0, 16);
                updateSettings();
            }
        }

        function endVotingNow() {
            if (confirm('এখনই ভোটিং বন্ধ করতে চান?')) {
                const now = new Date();
                now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
                document.getElementById('endTime').value = now.toISOString().slice(0, 16);
                updateSettings();
            }
        }

        function updateTimeDisplay() {
            const startTime = document.getElementById('startTime').value;
            const endTime = document.getElementById('endTime').value;
            
            const formatDate = (dateStr) => {
                // Parse as local datetime and convert to Bangladesh timezone
                const date = new Date(dateStr + '+06:00');
                return date.toLocaleString('bn-BD', { 
                    timeZone: 'Asia/Dhaka',
                    day: '2-digit', 
                    month: '2-digit', 
                    year: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: true
                });
            };
            
            // Get current time in Bangladesh
            const getBDTime = () => {
                return new Date().toLocaleString('en-US', { timeZone: 'Asia/Dhaka' });
            };
            
            document.getElementById('displayStartTime').textContent = formatDate(startTime);
            document.getElementById('displayEndTime').textContent = formatDate(endTime);
            
            // Update status using Bangladesh time
            const now = new Date(getBDTime()).getTime();
            const start = new Date(startTime + '+06:00').getTime();
            const end = new Date(endTime + '+06:00').getTime();
            
            const statusBadge = document.getElementById('votingStatus');
            if (now < start) {
                statusBadge.textContent = '⏳ আসন্ন';
                statusBadge.className = 'status-badge status-pending';
            } else if (now >= start && now <= end) {
                statusBadge.textContent = '🟢 চলমান';
                statusBadge.className = 'status-badge status-active';
            } else {
                statusBadge.textContent = '🔴 সমাপ্ত';
                statusBadge.className = 'status-badge status-ended';
            }
        }

        // Auto-refresh stats every 5 seconds
        async function refreshStats() {
            try {
                const response = await fetch('/admin/stats');
                const data = await response.json();
                
                if (data.totals) {
                    document.getElementById('totalPartyVotes').textContent = data.totals.party.toLocaleString();
                    document.getElementById('totalYesnoVotes').textContent = data.totals.yesno.toLocaleString();
                    document.getElementById('grandTotal').textContent = (data.totals.party + data.totals.yesno).toLocaleString();
                    
                    // Update banned count
                    if (data.banned) {
                        document.getElementById('bannedTotal').textContent = data.banned.total.toLocaleString();
                    }
                    
                    if (data.yesno) {
                        document.getElementById('yesCount').textContent = data.yesno.yes.count.toLocaleString();
                        document.getElementById('yesPercent').textContent = data.yesno.yes.percentage + '%';
                        document.getElementById('yesProgress').style.width = data.yesno.yes.percentage + '%';
                        document.getElementById('noCount').textContent = data.yesno.no.count.toLocaleString();
                        document.getElementById('noPercent').textContent = data.yesno.no.percentage + '%';
                        document.getElementById('noProgress').style.width = data.yesno.no.percentage + '%';
                    }

                    // Update party stats
                    if (data.party) {
                        Object.keys(data.party).forEach(partyId => {
                            const stat = data.party[partyId];
                            const item = document.querySelector(`[data-party-id="${partyId}"]`);
                            if (item) {
                                item.querySelector('.party-count').textContent = stat.count.toLocaleString();
                                item.querySelector('.party-percent').textContent = stat.percentage + '%';
                                item.querySelector('.progress-fill').style.width = stat.percentage + '%';
                            }
                        });
                    }

                    // Update district count
                    if (data.districts) {
                        document.getElementById('totalDistricts').textContent = data.districts.length;
                    }
                }
            } catch (error) {
                console.error('Error refreshing stats:', error);
            }
        }

        // Report Modal Functions
        function showReportModal() {
            loadReportData();
            document.getElementById('reportModal').classList.add('active');
        }

        function closeReportModal() {
            document.getElementById('reportModal').classList.remove('active');
        }

        async function loadReportData() {
            try {
                const response = await fetch('/admin/report-data');
                const data = await response.json();
                
                // Generated time
                document.getElementById('reportGeneratedAt').textContent = 'রিপোর্ট তৈরি: ' + data.generatedAt;
                
                // Party stats (already sorted by votes from backend)
                let partyHtml = '';
                let isFirst = true;
                data.parties.forEach(party => {
                    const icon = party.id === 1 ? '🌾' : (party.id === 2 ? '⚖️' : '🗳️');
                    const winnerBadge = isFirst ? '<span class="winner-badge">🏆 সর্বোচ্চ</span>' : '';
                    partyHtml += `
                        <div class="report-item" style="${isFirst ? 'border: 2px solid #22c55e;' : ''}">
                            <div class="report-item-name">
                                <span style="font-size: 2rem;">${icon}</span>
                                <span>${party.symbol}${winnerBadge}</span>
                            </div>
                            <div class="report-item-value">
                                <div class="count">${party.count.toLocaleString()}</div>
                                <div class="percent">${party.percentage}%</div>
                            </div>
                        </div>
                    `;
                    isFirst = false;
                });
                document.getElementById('reportPartyStats').innerHTML = partyHtml;
                
                // YesNo stats (sorted by votes)
                let yesnoHtml = '';
                isFirst = true;
                data.yesnoSorted.forEach(item => {
                    const winnerBadge = isFirst ? '<span class="winner-badge">🏆 সর্বোচ্চ</span>' : '';
                    yesnoHtml += `
                        <div class="report-item" style="border-left: 4px solid ${item.color}; ${isFirst ? 'border: 2px solid #22c55e;' : ''}">
                            <div class="report-item-name">
                                <span style="font-size: 2rem;">${item.icon}</span>
                                <span>${item.label}${winnerBadge}</span>
                            </div>
                            <div class="report-item-value">
                                <div class="count">${item.count.toLocaleString()}</div>
                                <div class="percent">${item.percentage}%</div>
                            </div>
                        </div>
                    `;
                    isFirst = false;
                });
                document.getElementById('reportYesnoStats').innerHTML = yesnoHtml;
                
                // District Party Stats (sorted by votes)
                let districtPartyHtml = '';
                data.districtParty.forEach((district, index) => {
                    const isTop = index < 3;
                    districtPartyHtml += `
                        <div class="report-district-item" style="${isTop ? 'border-left-color: #22c55e;' : ''}">
                            <span class="name">${district.city || 'অজানা'}${isTop ? ' 🔥' : ''}</span>
                            <span class="count">${district.total}</span>
                        </div>
                    `;
                });
                document.getElementById('reportDistrictParty').innerHTML = districtPartyHtml || '<p style="color: #888;">কোনো ডেটা নেই</p>';
                
                // District YesNo Stats (sorted by votes)
                let districtYesnoHtml = '';
                data.districtYesno.forEach((district, index) => {
                    const isTop = index < 3;
                    districtYesnoHtml += `
                        <div class="report-district-item" style="${isTop ? 'border-left-color: #22c55e;' : ''}">
                            <span class="name">${district.city || 'অজানা'}${isTop ? ' 🔥' : ''}</span>
                            <span class="count">${district.total}</span>
                        </div>
                    `;
                });
                document.getElementById('reportDistrictYesno').innerHTML = districtYesnoHtml || '<p style="color: #888;">কোনো ডেটা নেই</p>';
                
                // Totals (including banned count for display)
                document.getElementById('reportTotals').innerHTML = `
                    <div class="report-item">
                        <div class="report-item-name">🗳️ মোট মার্কা ভোট (বৈধ)</div>
                        <div class="report-item-value">
                            <div class="count">${data.totals.party.toLocaleString()}</div>
                        </div>
                    </div>
                    <div class="report-item">
                        <div class="report-item-name">📊 মোট গণভোট (বৈধ)</div>
                        <div class="report-item-value">
                            <div class="count">${data.totals.yesno.toLocaleString()}</div>
                        </div>
                    </div>
                    <div class="report-item">
                        <div class="report-item-name">📋 সর্বমোট ভোট (বৈধ + বাতিল)</div>
                        <div class="report-item-value">
                            <div class="count">${data.totals.allGrand.toLocaleString()}</div>
                        </div>
                    </div>
                    <div class="report-item" style="border-left: 4px solid #ef4444;">
                        <div class="report-item-name">⛔ বাতিল ভোট</div>
                        <div class="report-item-value">
                            <div class="count" style="color: #ef4444;">${data.banned.totalCount.toLocaleString()}</div>
                        </div>
                    </div>
                `;

                // Banned votes section
                if (data.banned.totalCount > 0) {
                    document.getElementById('reportBannedSection').style.display = 'block';
                    
                    document.getElementById('reportBannedSummary').innerHTML = `
                        <div style="display: flex; gap: 20px; flex-wrap: wrap;">
                            <div style="background: rgba(239, 68, 68, 0.1); padding: 10px 15px; border-radius: 8px;">
                                <span style="color: #888;">মার্কা বাতিল:</span> 
                                <strong style="color: #ef4444;">${data.banned.partyCount}</strong>
                            </div>
                            <div style="background: rgba(239, 68, 68, 0.1); padding: 10px 15px; border-radius: 8px;">
                                <span style="color: #888;">গণভোট বাতিল:</span> 
                                <strong style="color: #ef4444;">${data.banned.yesnoCount}</strong>
                            </div>
                        </div>
                    `;

                    // Banned party votes list
                    if (data.banned.partyList.length > 0) {
                        let bannedPartyHtml = '<h4 style="color: #ffd700; margin-bottom: 10px; font-size: 0.95rem;">🌾 বাতিল মার্কা ভোট:</h4>';
                        bannedPartyHtml += '<div style="max-height: 200px; overflow-y: auto; background: rgba(0,0,0,0.2); padding: 10px; border-radius: 8px;">';
                        data.banned.partyList.forEach((vote, index) => {
                            bannedPartyHtml += `
                                <div style="display: flex; justify-content: space-between; align-items: center; padding: 8px; background: rgba(239, 68, 68, 0.1); margin-bottom: 5px; border-radius: 5px; border-left: 3px solid #ef4444;">
                                    <div>
                                        <span style="font-weight: 600; color: #ffd700;">${vote.symbol}</span>
                                        <span style="color: #888; margin-left: 10px; font-size: 0.85rem;">${vote.email}</span>
                                        <span style="color: #666; margin-left: 10px; font-size: 0.8rem;">${vote.city}</span>
                                    </div>
                                    <span style="color: #666; font-size: 0.8rem;">${vote.created_at}</span>
                                </div>
                            `;
                        });
                        bannedPartyHtml += '</div>';
                        document.getElementById('reportBannedPartyList').innerHTML = bannedPartyHtml;
                    }

                    // Banned yesno votes list
                    if (data.banned.yesnoList.length > 0) {
                        let bannedYesnoHtml = '<h4 style="color: #ffd700; margin-bottom: 10px; font-size: 0.95rem;">📊 বাতিল গণভোট:</h4>';
                        bannedYesnoHtml += '<div style="max-height: 200px; overflow-y: auto; background: rgba(0,0,0,0.2); padding: 10px; border-radius: 8px;">';
                        data.banned.yesnoList.forEach((vote, index) => {
                            const icon = vote.vote === 'yes' ? '✅' : '❌';
                            bannedYesnoHtml += `
                                <div style="display: flex; justify-content: space-between; align-items: center; padding: 8px; background: rgba(239, 68, 68, 0.1); margin-bottom: 5px; border-radius: 5px; border-left: 3px solid #ef4444;">
                                    <div>
                                        <span style="font-weight: 600;">${icon} ${vote.vote_label}</span>
                                        <span style="color: #888; margin-left: 10px; font-size: 0.85rem;">${vote.email}</span>
                                        <span style="color: #666; margin-left: 10px; font-size: 0.8rem;">${vote.city}</span>
                                    </div>
                                    <span style="color: #666; font-size: 0.8rem;">${vote.created_at}</span>
                                </div>
                            `;
                        });
                        bannedYesnoHtml += '</div>';
                        document.getElementById('reportBannedYesnoList').innerHTML = bannedYesnoHtml;
                    }
                } else {
                    document.getElementById('reportBannedSection').style.display = 'none';
                }
            } catch (error) {
                console.error('Error loading report data:', error);
                showToast('❌ রিপোর্ট লোড করতে সমস্যা!', true);
            }
        }

        async function downloadReport() {
            const container = document.getElementById('reportContainer');
            // Hide banned section for main report
            const bannedSection = document.getElementById('reportBannedSection');
            const originalDisplay = bannedSection.style.display;
            bannedSection.style.display = 'none';
            
            try {
                showToast('📥 রিপোর্ট তৈরি হচ্ছে...');
                
                const canvas = await html2canvas(container, {
                    backgroundColor: '#0a0a1a',
                    scale: 2,
                    useCORS: true,
                    logging: false
                });
                
                const link = document.createElement('a');
                link.download = 'BD_Election_2026_Report_' + new Date().toISOString().slice(0, 10) + '.png';
                link.href = canvas.toDataURL('image/png');
                link.click();
                
                showToast('✅ রিপোর্ট ডাউনলোড হয়েছে!');
            } catch (error) {
                console.error('Error downloading report:', error);
                showToast('❌ ডাউনলোড ব্যর্থ!', true);
            }
            
            // Restore banned section
            bannedSection.style.display = originalDisplay;
        }

        async function downloadBannedReport() {
            const bannedSection = document.getElementById('reportBannedSection');
            
            if (bannedSection.style.display === 'none') {
                showToast('⛔ কোনো বাতিল ভোট নেই!', true);
                return;
            }
            
            // Create a temporary container for banned report
            const tempContainer = document.createElement('div');
            tempContainer.style.cssText = 'background: linear-gradient(135deg, #0a0a1a 0%, #1a1a3e 100%); padding: 30px; border-radius: 15px; min-width: 800px;';
            tempContainer.innerHTML = `
                <div style="text-align: center; margin-bottom: 30px; padding-bottom: 20px; border-bottom: 2px solid rgba(239, 68, 68, 0.3);">
                    <h1 style="color: #ef4444; font-size: 1.8rem; margin-bottom: 10px;">⛔ বাতিল ভোট রিপোর্ট</h1>
                    <h2 style="color: #ffd700; margin-bottom: 10px;">BD Election 2026</h2>
                    <p style="color: #aaa;">রিপোর্ট তৈরি: ${new Date().toLocaleString('bn-BD')}</p>
                </div>
                ${bannedSection.innerHTML.replace('max-height: 200px; overflow-y: auto;', 'max-height: none; overflow-y: visible;')}
                <div style="text-align: center; margin-top: 30px; padding-top: 20px; border-top: 1px solid rgba(255, 255, 255, 0.1); color: #888; font-size: 0.9rem;">
                    <p>Developed By Mir Javed Jeetu</p>
                    <p>election.metasoftinfo.com</p>
                </div>
            `;
            
            document.body.appendChild(tempContainer);
            
            try {
                showToast('📥 বাতিল ভোট রিপোর্ট তৈরি হচ্ছে...');
                
                const canvas = await html2canvas(tempContainer, {
                    backgroundColor: '#0a0a1a',
                    scale: 2,
                    useCORS: true,
                    logging: false
                });
                
                const link = document.createElement('a');
                link.download = 'BD_Election_2026_Banned_Votes_' + new Date().toISOString().slice(0, 10) + '.png';
                link.href = canvas.toDataURL('image/png');
                link.click();
                
                showToast('✅ বাতিল ভোট রিপোর্ট ডাউনলোড হয়েছে!');
            } catch (error) {
                console.error('Error downloading banned report:', error);
                showToast('❌ ডাউনলোড ব্যর্থ!', true);
            }
            
            document.body.removeChild(tempContainer);
        }

        async function autoBanInvalidEmails() {
            if (!confirm('অবৈধ ইমেইল ডোমেইনের সকল ভোট বাতিল করতে চান?')) {
                return;
            }
            
            showToast('🔍 অবৈধ ইমেইল খুঁজছে...');
            
            try {
                const response = await fetch('/admin/auto-ban-invalid-emails', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Content-Type': 'application/json'
                    }
                });
                
                const data = await response.json();
                
                if (data.success) {
                    showToast('✅ ' + data.message);
                    refreshStats();
                } else {
                    showToast('❌ ' + (data.message || 'ত্রুটি হয়েছে'), true);
                }
            } catch (error) {
                console.error('Error auto-banning:', error);
                showToast('❌ ত্রুটি হয়েছে!', true);
            }
        }

        // Initialize
        updateTimeDisplay();
        setInterval(refreshStats, 5000);
        setInterval(updateTimeDisplay, 1000);
    </script>
</body>
</html>
