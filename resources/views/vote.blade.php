<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>বাংলাদেশ নির্বাচন ২০২৬ - জরিপ</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🗳</text></svg>">
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #006A4E;
            --secondary: #F42A41;
            --gold: #FFD700;
            --dark: #1a1a2e;
            --darker: #0f0f1a;
            --light: #ffffff;
            --gray: #8892b0;
            --success: #00c853;
            --glass: rgba(255, 255, 255, 0.1);
        }

        body {
            font-family: 'Hind Siliguri', sans-serif;
            background: linear-gradient(135deg, var(--darker) 0%, var(--dark) 50%, #16213e 100%);
            min-height: 100vh;
            color: var(--light);
            overflow-x: hidden;
        }

        .bg-animation {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            overflow: hidden;
        }

        .bg-animation::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, var(--primary) 0%, transparent 50%);
            animation: rotate 30s linear infinite;
            opacity: 0.1;
        }

        @keyframes rotate {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        /* Header */
        header {
            text-align: center;
            padding: 40px 20px;
            position: relative;
        }

        .flag-stripe {
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--secondary), var(--primary));
            margin-bottom: 30px;
            border-radius: 2px;
        }

        .logo-container {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 20px;
            margin-bottom: 20px;
        }

        .bd-emblem {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            box-shadow: 0 10px 40px rgba(0, 106, 78, 0.4);
            animation: pulse 2s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        h1 {
            font-size: clamp(2rem, 5vw, 3.5rem);
            font-weight: 700;
            background: linear-gradient(135deg, var(--light), var(--gold));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 10px;
            text-shadow: 0 0 40px rgba(255, 215, 0, 0.3);
        }

        .subtitle {
            font-size: 1.2rem;
            color: var(--gray);
            margin-bottom: 30px;
        }

        /* Status Banner */
        .status-banner {
            background: var(--glass);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 25px;
            margin-bottom: 40px;
            text-align: center;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1.1rem;
            margin-bottom: 15px;
        }

        .status-badge.ongoing {
            background: linear-gradient(135deg, var(--success), #00e676);
            color: var(--dark);
            animation: glow 2s ease-in-out infinite;
        }

        .status-badge.ended {
            background: linear-gradient(135deg, var(--secondary), #ff6b6b);
        }

        .status-badge.not_started {
            background: linear-gradient(135deg, var(--gold), #ffa500);
            color: var(--dark);
        }

        @keyframes glow {
            0%, 100% { box-shadow: 0 0 20px rgba(0, 200, 83, 0.5); }
            50% { box-shadow: 0 0 40px rgba(0, 200, 83, 0.8); }
        }

        .status-badge .dot {
            width: 10px;
            height: 10px;
            background: currentColor;
            border-radius: 50%;
            animation: blink 1s infinite;
        }

        @keyframes blink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.3; }
        }

        .timer-label {
            color: var(--gray);
            font-size: 0.9rem;
            margin-bottom: 5px;
        }

        /* Poll Section */
        .poll-section {
            background: var(--glass);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 25px;
            padding: 35px;
            margin-bottom: 40px;
        }

        .poll-section h2 {
            text-align: center;
            font-size: 1.8rem;
            margin-bottom: 10px;
            color: var(--gold);
        }

        .poll-section .poll-subtitle {
            text-align: center;
            color: var(--gray);
            margin-bottom: 25px;
            font-size: 1rem;
        }

        .total-votes-inline {
            text-align: center;
            margin-bottom: 25px;
            padding: 15px;
            background: rgba(255, 215, 0, 0.1);
            border-radius: 15px;
            border: 1px solid rgba(255, 215, 0, 0.2);
        }

        .total-votes-inline span {
            font-size: 2rem;
            font-weight: 700;
            color: var(--gold);
        }

        .total-votes-inline small {
            color: var(--gray);
            display: block;
            margin-top: 5px;
        }

        /* Party Grid - 2 columns for 2 parties */
        .parties-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
            margin-bottom: 20px;
        }

        .party-card {
            background: rgba(255, 255, 255, 0.05);
            border: 2px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 30px;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
            text-align: center;
        }

        .party-card:hover {
            transform: translateY(-10px);
            border-color: var(--gold);
            box-shadow: 0 20px 60px rgba(255, 215, 0, 0.2);
        }

        .party-card.selected {
            border-color: var(--success);
            background: rgba(0, 200, 83, 0.1);
            box-shadow: 0 0 30px rgba(0, 200, 83, 0.3);
        }

        .party-card.disabled {
            opacity: 0.5;
            cursor: not-allowed;
            pointer-events: none;
        }

        .party-symbol-icon {
            width: 100px;
            height: 100px;
            margin: 0 auto 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            color: white;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
        }

        .party-info h3 {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .party-symbol-name {
            font-size: 1.1rem;
            color: var(--gold);
            margin-bottom: 20px;
            display: block;
        }

        .party-stats {
            margin-top: 15px;
        }

        .progress-bar {
            height: 10px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 5px;
            overflow: hidden;
            margin-bottom: 12px;
        }

        .progress-fill {
            height: 100%;
            border-radius: 5px;
            transition: width 0.5s ease;
        }

        .party-votes {
            display: flex;
            justify-content: space-between;
            font-size: 1rem;
        }

        .party-votes .count {
            font-weight: 600;
        }

        .party-votes .percentage {
            color: var(--gold);
            font-weight: 600;
        }

        /* Yes/No Poll */
        .yesno-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
            margin-bottom: 20px;
        }

        .yesno-card {
            background: rgba(255, 255, 255, 0.05);
            border: 2px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 40px 30px;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            text-align: center;
        }

        .yesno-card:hover {
            transform: translateY(-10px);
        }

        .yesno-card.yes:hover {
            border-color: var(--success);
            box-shadow: 0 20px 60px rgba(0, 200, 83, 0.3);
        }

        .yesno-card.no:hover {
            border-color: var(--secondary);
            box-shadow: 0 20px 60px rgba(244, 42, 65, 0.3);
        }

        .yesno-card.selected {
            transform: scale(1.02);
        }

        .yesno-card.yes.selected {
            border-color: var(--success);
            background: rgba(0, 200, 83, 0.15);
        }

        .yesno-card.no.selected {
            border-color: var(--secondary);
            background: rgba(244, 42, 65, 0.15);
        }

        .yesno-card.disabled {
            opacity: 0.5;
            cursor: not-allowed;
            pointer-events: none;
        }

        .yesno-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
        }

        .yesno-card.yes .yesno-icon {
            background: linear-gradient(135deg, var(--success), #00e676);
        }

        .yesno-card.no .yesno-icon {
            background: linear-gradient(135deg, var(--secondary), #ff6b6b);
        }

        .yesno-card h3 {
            font-size: 2rem;
            margin-bottom: 15px;
        }

        .yesno-card.yes h3 {
            color: var(--success);
        }

        .yesno-card.no h3 {
            color: var(--secondary);
        }

        .yesno-stats {
            margin-top: 15px;
        }

        .yesno-stats .count {
            font-size: 1.5rem;
            font-weight: 700;
            display: block;
        }

        .yesno-stats .percentage {
            color: var(--gold);
            font-size: 1.1rem;
        }

        /* Winner Banner */
        .winner-banner {
            background: linear-gradient(135deg, var(--gold), #ffa500);
            border-radius: 20px;
            padding: 30px;
            margin-top: 30px;
            text-align: center;
            color: var(--dark);
            position: relative;
            overflow: hidden;
        }

        .winner-banner::before {
            content: '🏆';
            position: absolute;
            font-size: 100px;
            opacity: 0.1;
            right: -10px;
            top: -10px;
        }

        .winner-banner h3 {
            font-size: 1.3rem;
            margin-bottom: 10px;
        }

        .winner-name {
            font-size: 2rem;
            font-weight: 700;
        }

        /* Already Voted */
        .already-voted-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(0, 200, 83, 0.2);
            border: 1px solid var(--success);
            color: var(--success);
            padding: 10px 20px;
            border-radius: 50px;
            font-weight: 500;
            margin-bottom: 20px;
        }

        /* Vote Form Modal */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(10px);
            z-index: 1000;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .modal-overlay.active {
            display: flex;
        }

        .modal {
            background: linear-gradient(135deg, var(--dark), var(--darker));
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 25px;
            padding: 40px;
            max-width: 450px;
            width: 100%;
            text-align: center;
            animation: modalIn 0.3s ease;
        }

        @keyframes modalIn {
            from {
                opacity: 0;
                transform: scale(0.9);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .modal h3 {
            font-size: 1.8rem;
            margin-bottom: 10px;
        }

        .modal .selected-choice {
            font-size: 1.3rem;
            color: var(--gold);
            margin-bottom: 25px;
            padding: 15px;
            background: rgba(255, 215, 0, 0.1);
            border-radius: 12px;
        }

        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--gray);
            font-size: 0.95rem;
        }

        .form-group input {
            width: 100%;
            padding: 15px 20px;
            border: 2px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.05);
            color: var(--light);
            font-size: 1rem;
            font-family: inherit;
            transition: all 0.3s ease;
        }

        .form-group input:focus {
            outline: none;
            border-color: var(--gold);
            background: rgba(255, 255, 255, 0.1);
        }

        .form-group input::placeholder {
            color: var(--gray);
        }

        .form-group select {
            width: 100%;
            padding: 15px 20px;
            border: 2px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            background: #1a1a2e;
            color: #ffffff;
            font-size: 1rem;
            font-family: inherit;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .form-group select:focus {
            outline: none;
            border-color: var(--gold);
        }

        .form-group select option {
            background: #1a1a2e;
            color: #ffffff;
            padding: 10px;
        }

        .btn {
            padding: 15px 40px;
            border: none;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: inherit;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--success));
            color: white;
            width: 100%;
            margin-bottom: 15px;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(0, 106, 78, 0.4);
        }

        .btn-secondary {
            background: transparent;
            border: 2px solid rgba(255, 255, 255, 0.2);
            color: var(--gray);
            width: 100%;
        }

        .btn-secondary:hover {
            border-color: var(--secondary);
            color: var(--secondary);
        }

        .btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        /* Toast Messages */
        .toast {
            position: fixed;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%) translateY(100px);
            padding: 15px 30px;
            border-radius: 12px;
            font-weight: 500;
            z-index: 2000;
            transition: transform 0.3s ease;
            max-width: 90%;
            text-align: center;
        }

        .toast.show {
            transform: translateX(-50%) translateY(0);
        }

        .toast.success {
            background: linear-gradient(135deg, var(--success), #00e676);
            color: var(--dark);
        }

        .toast.error {
            background: linear-gradient(135deg, var(--secondary), #ff6b6b);
            color: white;
        }

        /* Footer */
        footer {
            text-align: center;
            padding: 40px 20px;
            color: var(--gray);
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin-top: 60px;
        }

        footer p {
            margin-bottom: 10px;
        }

        .disclaimer {
            font-size: 0.85rem;
            max-width: 600px;
            margin: 0 auto;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .container {
                padding: 15px;
            }

            header {
                padding: 20px 15px;
            }

            .bd-emblem {
                width: 60px;
                height: 60px;
                font-size: 30px;
            }

            .poll-section {
                padding: 25px 20px;
            }

            .parties-grid,
            .yesno-grid {
                grid-template-columns: 1fr;
            }

            .party-card,
            .yesno-card {
                padding: 25px 20px;
            }

            .party-symbol-icon {
                width: 80px;
                height: 80px;
                font-size: 2rem;
            }

            .modal {
                padding: 25px;
            }
        }

        /* Loading Spinner */
        .spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 2px solid rgba(255,255,255,0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 0.8s ease-in-out infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <div class="bg-animation"></div>

    <div class="container">
        <header>
            <div class="flag-stripe"></div>
            <div class="logo-container">
                <div class="bd-emblem">🗳️</div>
            </div>
            <h1>বাংলাদেশ নির্বাচন ২০২৬</h1>
            <p class="subtitle">জনমত জরিপ - আপনার মতামত জানান</p>
        </header>

        <!-- Status Banner -->
        <div class="status-banner">
            <div class="status-badge {{ $votingStatus }}">
                <span class="dot"></span>
                @if($votingStatus === 'ongoing')
                    সরাসরি ভোটিং চলছে
                @elseif($votingStatus === 'ended')
                    ভোটিং শেষ হয়েছে
                @else
                    ভোটিং শীঘ্রই শুরু হবে
                @endif
            </div>
            @if($votingStatus === 'ongoing')
            <div class="countdown-timer" id="countdownTimer" style="margin-top: 15px;">
                <div style="display: flex; justify-content: center; gap: 15px;">
                    <div class="countdown-box" style="background: var(--glass); padding: 15px 20px; border-radius: 10px; text-align: center;">
                        <span id="countDays" style="font-size: 2rem; font-weight: 700; color: var(--gold);">0</span>
                        <div style="font-size: 0.8rem; color: var(--gray);">দিন</div>
                    </div>
                    <div class="countdown-box" style="background: var(--glass); padding: 15px 20px; border-radius: 10px; text-align: center;">
                        <span id="countHours" style="font-size: 2rem; font-weight: 700; color: var(--gold);">0</span>
                        <div style="font-size: 0.8rem; color: var(--gray);">ঘন্টা</div>
                    </div>
                    <div class="countdown-box" style="background: var(--glass); padding: 15px 20px; border-radius: 10px; text-align: center;">
                        <span id="countMinutes" style="font-size: 2rem; font-weight: 700; color: var(--gold);">0</span>
                        <div style="font-size: 0.8rem; color: var(--gray);">মিনিট</div>
                    </div>
                    <div class="countdown-box" style="background: var(--glass); padding: 15px 20px; border-radius: 10px; text-align: center;">
                        <span id="countSeconds" style="font-size: 2rem; font-weight: 700; color: var(--secondary);">0</span>
                        <div style="font-size: 0.8rem; color: var(--gray);">সেকেন্ড</div>
                    </div>
                </div>
                <div style="margin-top: 10px; color: var(--gray);">ভোটিং শেষ হতে বাকি</div>
            </div>
            @endif
            <div class="timer-label">
                @if($votingStatus === 'ongoing')
                    শেষ হবে: ১০ ফেব্রুয়ারি ২০২৬, বিকাল ৩:০০ টা
                @elseif($votingStatus === 'not_started')
                    শুরু হবে: ৯ ফেব্রুয়ারি ২০২৬, রাত ১০:০০ টা
                @else
                    ধন্যবাদ সকল অংশগ্রহণকারীদের!
                @endif
            </div>
        </div>

        <!-- Poll 1: Party/Marka Poll -->
        <section class="poll-section">
            <h2>🗳️ পোল ১: মার্কা নির্বাচন</h2>
            <p class="poll-subtitle">আপনি কোন মার্কায় ভোট দিতে চান?</p>
            <p class="poll-subtitle" style="color: #00c853; font-size: 0.9rem;">🔒 আপনার ভোট সম্পূর্ণ গোপনীয় - কে ভোট দিয়েছে তা জানা যাবে না</p>
            
            <div class="total-votes-inline">
                <span id="totalPartyVotes">{{ number_format($totalPartyVotes) }}</span>
                <small>মোট ভোট পড়েছে</small>
            </div>

            <div id="partyVotedBadge" class="already-voted-badge" style="display: none; margin: 0 auto 20px; width: fit-content;">
                ✅ আপনি এই পোলে ভোট দিয়েছেন
            </div>

            <div class="parties-grid" id="partiesGrid">
                @foreach($parties as $party)
                <div class="party-card" data-party-id="{{ $party->id }}" data-party-name="{{ $party->symbol }}" data-party-symbol="{{ $party->symbol }}">
                    <div class="party-symbol-icon" style="background: {{ $party->color }};">
                        @if($party->id == 1)
                            🌾
                        @elseif($party->id == 2)
                            ⚖️
                        @else
                            🗳️
                        @endif
                    </div>
                    <div class="party-info">
                        <h3 style="font-size: 1.8rem; color: var(--gold);">{{ $party->symbol }}</h3>
                    </div>
                    <div class="party-stats">
                        <div class="progress-bar">
                            <div class="progress-fill" style="background: {{ $party->color }}; width: {{ $totalPartyVotes > 0 ? ($party->vote_count / $totalPartyVotes) * 100 : 0 }}%;"></div>
                        </div>
                        <div class="party-votes">
                            <span class="count">{{ number_format($party->vote_count) }} ভোট</span>
                            <span class="percentage">{{ $totalPartyVotes > 0 ? round(($party->vote_count / $totalPartyVotes) * 100, 1) : 0 }}%</span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            @if($votingStatus === 'ended' && $partyWinner)
            <div class="winner-banner">
                <h3>🎉 বিজয়ী মার্কা 🎉</h3>
                <div class="winner-name">{{ $partyWinner->symbol }}</div>
            </div>
            @endif
        </section>

        <!-- Poll 2: Yes/No Poll -->
        <section class="poll-section">
            <h2>🗳️ পোল ২: গণভোট</h2>
            <p class="poll-subtitle">আপনি কি জুলাই সনদ বাস্তবায়ন চান?</p>
            <p class="poll-subtitle" style="color: #00c853; font-size: 0.9rem;">🔒 আপনার ভোট সম্পূর্ণ গোপনীয় - কে ভোট দিয়েছে তা জানা যাবে না</p>
            
            <div class="total-votes-inline">
                <span id="totalYesnoVotes">{{ number_format($totalYesnoVotes) }}</span>
                <small>মোট ভোট পড়েছে</small>
            </div>

            <div id="yesnoVotedBadge" class="already-voted-badge" style="display: none; margin: 0 auto 20px; width: fit-content;">
                ✅ আপনি এই পোলে ভোট দিয়েছেন
            </div>

            <div class="yesno-grid" id="yesnoGrid">
                <div class="yesno-card yes" data-vote="yes">
                    <div class="yesno-icon">👍</div>
                    <h3>হ্যাঁ</h3>
                    <div class="yesno-stats">
                        <span class="count" id="yesCount">{{ number_format($yesVotes) }}</span>
                        <span class="percentage" id="yesPercentage">{{ $totalYesnoVotes > 0 ? round(($yesVotes / $totalYesnoVotes) * 100, 1) : 0 }}%</span>
                    </div>
                </div>
                <div class="yesno-card no" data-vote="no">
                    <div class="yesno-icon">👎</div>
                    <h3>না</h3>
                    <div class="yesno-stats">
                        <span class="count" id="noCount">{{ number_format($noVotes) }}</span>
                        <span class="percentage" id="noPercentage">{{ $totalYesnoVotes > 0 ? round(($noVotes / $totalYesnoVotes) * 100, 1) : 0 }}%</span>
                    </div>
                </div>
            </div>

            @if($votingStatus === 'ended' && $yesnoWinner)
            <div class="winner-banner">
                <h3>🎉 জরিপ ফলাফল 🎉</h3>
                <div class="winner-name">
                    @if($yesnoWinner === 'yes')
                        সংখ্যাগরিষ্ঠ বলেছেন: হ্যাঁ 👍
                    @elseif($yesnoWinner === 'no')
                        সংখ্যাগরিষ্ঠ বলেছেন: না 👎
                    @else
                        সমান সমান!
                    @endif
                </div>
            </div>
            @endif
        </section>

        <!-- বাতিল ভোট তথ্য -->
        <div id="bannedVotesInfo" style="display: none; background: linear-gradient(135deg, rgba(239, 68, 68, 0.15), rgba(239, 68, 68, 0.05)); border: 2px solid rgba(239, 68, 68, 0.5); border-radius: 15px; padding: 20px; margin-top: 30px; text-align: center;">
            <h3 style="color: #ef4444; margin-bottom: 15px;">⛔ বাতিল ভোট তথ্য</h3>
            <p style="color: var(--gray); font-size: 0.95rem; margin-bottom: 10px;">নিম্নলিখিত ভোটগুলো অবৈধ/ভুয়া ইমেইল ডোমেইন থেকে এসেছে বলে বাতিল করা হয়েছে</p>
            <div style="display: flex; justify-content: center; gap: 30px; flex-wrap: wrap;">
                <div style="background: rgba(239, 68, 68, 0.2); padding: 15px 25px; border-radius: 10px;">
                    <span style="font-size: 1.8rem; font-weight: 700; color: #ef4444;" id="bannedPartyVotesCount">0</span>
                    <p style="color: var(--gray); font-size: 0.85rem; margin-top: 5px;">দলীয় পোলে বাতিল</p>
                </div>
                <div style="background: rgba(239, 68, 68, 0.2); padding: 15px 25px; border-radius: 10px;">
                    <span style="font-size: 1.8rem; font-weight: 700; color: #ef4444;" id="bannedYesnoVotesCount">0</span>
                    <p style="color: var(--gray); font-size: 0.85rem; margin-top: 5px;">গণভোটে বাতিল</p>
                </div>
                <div style="background: rgba(239, 68, 68, 0.3); padding: 15px 25px; border-radius: 10px;">
                    <span style="font-size: 1.8rem; font-weight: 700; color: #ef4444;" id="bannedTotalVotes">0</span>
                    <p style="color: var(--gray); font-size: 0.85rem; margin-top: 5px;">মোট বাতিল</p>
                </div>
            </div>
        </div>

        <!-- বাতিল ভোট বিস্তারিত Modal -->
        <div id="bannedDetailsModal" class="modal" style="display: none;">
            <div class="modal-content" style="max-width: 700px; max-height: 80vh; overflow-y: auto;">
                <span class="close-btn" onclick="closeBannedDetailsModal()">&times;</span>
                <h2 style="color: #ef4444; text-align: center; margin-bottom: 20px;">⛔ বাতিল ভোটের তালিকা</h2>
                <p style="color: var(--gray); text-align: center; margin-bottom: 20px; font-size: 0.9rem;">🤖 স্বয়ংক্রিয় সিস্টেম দ্বারা ভুয়া/অবৈধ ইমেইল ডোমেইন সনাক্ত করা হয়েছে</p>
                <div id="bannedDetailsList" style="padding: 10px;"></div>
            </div>
        </div>

        <!-- লোকেশন ওয়াইজ ভোট ম্যাট্রিক্স -->
        <section class="poll-section" style="margin-top: 40px;">
            <h2>📍 এলাকা ভিত্তিক ভোট</h2>
            <p class="poll-subtitle">কোন এলাকা থেকে কত ভোট পড়েছে - লাইভ আপডেট</p>
            
            <div id="locationMatrix" style="margin-top: 20px;">
                <div style="text-align: center; padding: 40px; color: var(--gray);">
                    <div class="spinner" style="margin: 0 auto 15px;"></div>
                    লোকেশন ডাটা লোড হচ্ছে...
                </div>
            </div>
        </section>

        <!-- শুভকামনা বার্তা -->
        <section class="message-section" style="background: linear-gradient(135deg, rgba(0, 106, 78, 0.2), rgba(244, 42, 65, 0.2)); border: 2px solid var(--gold); border-radius: 20px; padding: 40px; margin-top: 40px; text-align: center;">
            <div style="font-size: 3rem; margin-bottom: 20px;">🇧🇩</div>
            <h2 style="font-size: 1.8rem; color: var(--gold); margin-bottom: 20px;">সবার প্রতি শুভকামনা</h2>
            <p style="font-size: 1.3rem; line-height: 2; color: var(--light); max-width: 800px; margin: 0 auto;">
                যে ক্ষমতায় আসুক বা জিতুক, সবার কাছে একটাই চাওয়া — <span style="color: var(--gold); font-weight: 600;">দেশটাকে সুন্দর করে চালাতে, দুর্নীতিমুক্ত করতে।</span>
            </p>
            <p style="font-size: 1.2rem; line-height: 2; color: var(--gray); max-width: 800px; margin: 20px auto;">
                সততা, ন্যায়বিচার ও জনগণের কল্যাণে সব দল মিলে মিশে কাজ করুক — এটাই আমাদের প্রত্যাশা।
            </p>
            <div style="background: linear-gradient(135deg, var(--primary), var(--secondary)); padding: 20px 40px; border-radius: 15px; display: inline-block; margin-top: 20px;">
                <p style="font-size: 1.4rem; font-weight: 700; color: white; margin: 0;">
                    🗳️ ১২ তারিখে সবাই জাতীয় নির্বাচনে অংশ নিন! 🗳️
                </p>
            </div>
        </section>
    </div>

    <!-- Party Vote Modal -->
    <div class="modal-overlay" id="partyModal">
        <div class="modal">
            <h3>আপনার ভোট নিশ্চিত করুন</h3>
            <div class="selected-choice" id="selectedPartyName"></div>
            <p style="color: #00c853; font-size: 0.85rem; margin-bottom: 20px;">🔒 আপনার ভোট সম্পূর্ণ গোপনীয় থাকবে</p>
            <form id="partyVoteForm">
                <input type="hidden" id="partyId" name="party_id">
                <input type="hidden" id="partyDeviceFingerprint" name="device_fingerprint">
                <div class="form-group">
                    <label for="partyDistrict">আপনার জেলা</label>
                    <select id="partyDistrict" name="district" required style="width: 100%; padding: 12px; border: 1px solid rgba(255,255,255,0.2); border-radius: 8px; background: #1a1a2e; color: #ffffff; font-size: 1rem;">
                        <option value="">জেলা নির্বাচন করুন</option>
                        <option value="বরিশাল">বরিশাল</option>
                        <option value="চট্টগ্রাম">চট্টগ্রাম</option>
                        <option value="কুমিল্লা">কুমিল্লা</option>
                        <option value="ঢাকা">ঢাকা</option>
                        <option value="খুলনা">খুলনা</option>
                        <option value="ময়মনসিংহ">ময়মনসিংহ</option>
                        <option value="রাজশাহী">রাজশাহী</option>
                        <option value="সিলেট">সিলেট</option>
                        <option value="রংপুর">রংপুর</option>
                        <option value="গাজীপুর">গাজীপুর</option>
                        <option value="নারায়ণগঞ্জ">নারায়ণগঞ্জ</option>
                        <option value="নেত্রকোনা">নেত্রকোনা</option>
                        <option value="জামালপুর">জামালপুর</option>
                        <option value="বগুড়া">বগুড়া</option>
                        <option value="নরসিংদী">নরসিংদী</option>
                        <option value="নোয়াখালী">নোয়াখালী</option>
                        <option value="সিরাজগঞ্জ">সিরাজগঞ্জ</option>
                        <option value="পঞ্চগড়">পঞ্চগড়</option>
                        <option value="কক্সবাজার">কক্সবাজার</option>
                        <option value="ফেনী">ফেনী</option>
                        <option value="লক্ষ্মীপুর">লক্ষ্মীপুর</option>
                        <option value="হবিগঞ্জ">হবিগঞ্জ</option>
                        <option value="মৌলভীবাজার">মৌলভীবাজার</option>
                        <option value="সুনামগঞ্জ">সুনামগঞ্জ</option>
                        <option value="ব্রাহ্মণবাড়িয়া">ব্রাহ্মণবাড়িয়া</option>
                        <option value="চাঁদপুর">চাঁদপুর</option>
                        <option value="দিনাজপুর">দিনাজপুর</option>
                        <option value="নওগাঁ">নওগাঁ</option>
                        <option value="পাবনা">পাবনা</option>
                        <option value="শেরপুর">শেরপুর</option>
                        <option value="ঠাকুরগাঁও">ঠাকুরগাঁও</option>
                        <option value="টাঙ্গাইল">টাঙ্গাইল</option>
                        <option value="জয়পুরহাট">জয়পুরহাট</option>
                        <option value="নীলফামারী">নীলফামারী</option>
                        <option value="লালমনিরহাট">লালমনিরহাট</option>
                        <option value="কুড়িগ্রাম">কুড়িগ্রাম</option>
                        <option value="মেহেরপুর">মেহেরপুর</option>
                        <option value="মাদারীপুর">মাদারীপুর</option>
                        <option value="ফরিদপুর">ফরিদপুর</option>
                        <option value="গোপালগঞ্জ">গোপালগঞ্জ</option>
                        <option value="শরীয়তপুর">শরীয়তপুর</option>
                        <option value="নটোর">নটোর</option>
                        <option value="মাগুরা">মাগুরা</option>
                        <option value="মানিকগঞ্জ">মানিকগঞ্জ</option>
                        <option value="মুন্সিগঞ্জ">মুন্সিগঞ্জ</option>
                        <option value="জামালপুর">জামালপুর</option>
                        <option value="কিশোরগঞ্জ">কিশোরগঞ্জ</option>
                        <option value="নীলফামারী">নীলফামারী</option>
                        <option value="পিরোজপুর">পিরোজপুর</option>
                        <option value="পটুয়াখালী">পটুয়াখালী</option>
                        <option value="নাটোর">নাটোর</option>
                        <option value="রাজবাড়ী">রাজবাড়ী</option>
                        <option value="চাপাইনবাবগঞ্জ">চাপাইনবাবগঞ্জ</option>
                        <option value="নরসিংদী">নরসিংদী</option>
                        <option value="সাতক্ষীরা">সাতক্ষীরা</option>
                        <option value="বাগেরহাট">বাগেরহাট</option>
                        <option value="নওগাঁ">নওগাঁ</option>
                        <option value="যশোর">যশোর</option>
                        <option value="মেহেরপুর">মেহেরপুর</option>
                        <option value="বিদেশ" >বিদেশে আছি</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="partyPhone">আপনার মোবাইল নম্বর</label>
                    <input type="tel" id="partyPhone" name="phone" placeholder="01XXXXXXXXX" pattern="01[0-9]{9}" maxlength="11" required>
                    <small style="color: var(--gray);">বাংলাদেশী মোবাইল নম্বর (১১ ডিজিট)</small>
                </div>
                <div class="form-group">
                    <label for="partyEmail">আপনার ইমেইল</label>
                    <input type="email" id="partyEmail" name="email" placeholder="example@email.com" required>
                    <small style="color: var(--gray);">সঠিক ইমেইল ঠিকানা দিন</small>
                </div>
                <button type="submit" class="btn btn-primary" id="partySubmitBtn">
                    ভোট দিন
                </button>
                <button type="button" class="btn btn-secondary" onclick="closePartyModal()">
                    বাতিল করুন
                </button>
            </form>
        </div>
    </div>

    <!-- Yes/No Vote Modal -->
    <div class="modal-overlay" id="yesnoModal">
        <div class="modal">
            <h3>আপনার ভোট নিশ্চিত করুন</h3>
            <div class="selected-choice" id="selectedYesno"></div>
            <p style="color: #00c853; font-size: 0.85rem; margin-bottom: 20px;">🔒 আপনার ভোট সম্পূর্ণ গোপনীয় থাকবে</p>
            <form id="yesnoVoteForm">
                <input type="hidden" id="yesnoVote" name="vote">
                <input type="hidden" id="yesnoDeviceFingerprint" name="device_fingerprint">
                <div class="form-group">
                    <label for="yesnoDistrict">আপনার জেলা</label>
                    <select id="yesnoDistrict" name="district" required style="width: 100%; padding: 12px; border: 1px solid rgba(255,255,255,0.2); border-radius: 8px; background: #1a1a2e; color: #ffffff; font-size: 1rem;">
                        <option value="">জেলা নির্বাচন করুন</option>
                        <option value="বরিশাল">বরিশাল</option>
                        <option value="চট্টগ্রাম">চট্টগ্রাম</option>
                        <option value="কুমিল্লা">কুমিল্লা</option>
                        <option value="ঢাকা">ঢাকা</option>
                        <option value="খুলনা">খুলনা</option>
                        <option value="ময়মনসিংহ">ময়মনসিংহ</option>
                        <option value="রাজশাহী">রাজশাহী</option>
                        <option value="সিলেট">সিলেট</option>
                        <option value="রংপুর">রংপুর</option>
                        <option value="গাজীপুর">গাজীপুর</option>
                        <option value="নারায়ণগঞ্জ">নারায়ণগঞ্জ</option>
                        <option value="নেত্রকোনা">নেত্রকোনা</option>
                        <option value="জামালপুর">জামালপুর</option>
                        <option value="বগুড়া">বগুড়া</option>
                        <option value="নরসিংদী">নরসিংদী</option>
                        <option value="নোয়াখালী">নোয়াখালী</option>
                        <option value="সিরাজগঞ্জ">সিরাজগঞ্জ</option>
                        <option value="পঞ্চগড়">পঞ্চগড়</option>
                        <option value="কক্সবাজার">কক্সবাজার</option>
                        <option value="ফেনী">ফেনী</option>
                        <option value="লক্ষ্মীপুর">লক্ষ্মীপুর</option>
                        <option value="হবিগঞ্জ">হবিগঞ্জ</option>
                        <option value="মৌলভীবাজার">মৌলভীবাজার</option>
                        <option value="সুনামগঞ্জ">সুনামগঞ্জ</option>
                        <option value="ব্রাহ্মণবাড়িয়া">ব্রাহ্মণবাড়িয়া</option>
                        <option value="চাঁদপুর">চাঁদপুর</option>
                        <option value="দিনাজপুর">দিনাজপুর</option>
                        <option value="নওগাঁ">নওগাঁ</option>
                        <option value="পাবনা">পাবনা</option>
                        <option value="শেরপুর">শেরপুর</option>
                        <option value="ঠাকুরগাঁও">ঠাকুরগাঁও</option>
                        <option value="টাঙ্গাইল">টাঙ্গাইল</option>
                        <option value="জয়পুরহাট">জয়পুরহাট</option>
                        <option value="নীলফামারী">নীলফামারী</option>
                        <option value="লালমনিরহাট">লালমনিরহাট</option>
                        <option value="কুড়িগ্রাম">কুড়িগ্রাম</option>
                        <option value="মেহেরপুর">মেহেরপুর</option>
                        <option value="মাদারীপুর">মাদারীপুর</option>
                        <option value="ফরিদপুর">ফরিদপুর</option>
                        <option value="গোপালগঞ্জ">গোপালগঞ্জ</option>
                        <option value="শরীয়তপুর">শরীয়তপুর</option>
                        <option value="নটোর">নটোর</option>
                        <option value="মাগুরা">মাগুরা</option>
                        <option value="মানিকগঞ্জ">মানিকগঞ্জ</option>
                        <option value="মুন্সিগঞ্জ">মুন্সিগঞ্জ</option>
                        <option value="জামালপুর">জামালপুর</option>
                        <option value="কিশোরগঞ্জ">কিশোরগঞ্জ</option>
                        <option value="নীলফামারী">নীলফামারী</option>
                        <option value="পিরোজপুর">পিরোজপুর</option>
                        <option value="পটুয়াখালী">পটুয়াখালী</option>
                        <option value="নাটোর">নাটোর</option>
                        <option value="রাজবাড়ী">রাজবাড়ী</option>
                        <option value="চাপাইনবাবগঞ্জ">চাপাইনবাবগঞ্জ</option>
                        <option value="নরসিংদী">নরসিংদী</option>
                        <option value="সাতক্ষীরা">সাতক্ষীরা</option>
                        <option value="বাগেরহাট">বাগেরহাট</option>
                        <option value="নওগাঁ">নওগাঁ</option>
                        <option value="যশোর">যশোর</option>
                        <option value="মেহেরপুর">মেহেরপুর</option>
                        <option value="বিদেশ" >বিদেশে আছি</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="yesnoPhone">আপনার মোবাইল নম্বর</label>
                    <input type="tel" id="yesnoPhone" name="phone" placeholder="01XXXXXXXXX" pattern="01[0-9]{9}" maxlength="11" required>
                    <small style="color: var(--gray);">বাংলাদেশী মোবাইল নম্বর (১১ ডিজিট)</small>
                </div>
                <div class="form-group">
                    <label for="yesnoEmail">আপনার ইমেইল</label>
                    <input type="email" id="yesnoEmail" name="email" placeholder="example@email.com" required>
                    <small style="color: var(--gray);">সঠিক ইমেইল ঠিকানা দিন</small>
                </div>
                <button type="submit" class="btn btn-primary" id="yesnoSubmitBtn">
                    ভোট দিন
                </button>
                <button type="button" class="btn btn-secondary" onclick="closeYesnoModal()">
                    বাতিল করুন
                </button>
            </form>
        </div>
    </div>

    <!-- Toast Message -->
    <div class="toast" id="toast"></div>

    <footer>
        <p><strong>বাংলাদেশ নির্বাচন ২০২৬ - জনমত জরিপ</strong></p>
        <p class="disclaimer">
            এটি একটি অনানুষ্ঠানিক জনমত জরিপ। এই জরিপের ফলাফল প্রকৃত নির্বাচন ফলাফলের সাথে সম্পর্কিত নয়।
            প্রতিটি ব্যক্তি প্রতিটি পোলে শুধুমাত্র একবার ভোট দিতে পারবেন।
        </p>
        <p style="margin-top: 20px; padding-top: 15px; border-top: 1px solid rgba(255,255,255,0.1); color: var(--gold); font-size: 0.9rem;">
            💻 Developed By <strong>Mir Javed Jeetu</strong>
        </p>
    </footer>

    <script>
        // Device Fingerprint Generation
        function generateFingerprint() {
            const canvas = document.createElement('canvas');
            const ctx = canvas.getContext('2d');
            ctx.textBaseline = 'top';
            ctx.font = '14px Arial';
            ctx.textBaseline = 'alphabetic';
            ctx.fillStyle = '#f60';
            ctx.fillRect(125, 1, 62, 20);
            ctx.fillStyle = '#069';
            ctx.fillText('BDElection2026', 2, 15);
            ctx.fillStyle = 'rgba(102, 204, 0, 0.7)';
            ctx.fillText('BDElection2026', 4, 17);
            
            const canvasData = canvas.toDataURL();
            
            const fingerprint = [
                navigator.userAgent,
                navigator.language,
                screen.colorDepth,
                screen.width + 'x' + screen.height,
                new Date().getTimezoneOffset(),
                navigator.platform,
                canvasData
            ].join('|');
            
            let hash = 0;
            for (let i = 0; i < fingerprint.length; i++) {
                const char = fingerprint.charCodeAt(i);
                hash = ((hash << 5) - hash) + char;
                hash = hash & hash;
            }
            
            return 'fp_' + Math.abs(hash).toString(36) + '_' + Date.now().toString(36);
        }

        let deviceFingerprint = localStorage.getItem('bd_election_fp');
        if (!deviceFingerprint) {
            deviceFingerprint = generateFingerprint();
            localStorage.setItem('bd_election_fp', deviceFingerprint);
        }
        
        // রিসেট করা হয়েছে - পুরানো ভোট ক্লিয়ার
        localStorage.removeItem('bd_election_voted_party');
        localStorage.removeItem('bd_election_voted_yesno');
        localStorage.removeItem('bd_election_fp');
        
        // নতুন ফিঙ্গারপ্রিন্ট তৈরি
        deviceFingerprint = generateFingerprint() + '_' + Date.now();
        
        document.getElementById('partyDeviceFingerprint').value = deviceFingerprint;
        document.getElementById('yesnoDeviceFingerprint').value = deviceFingerprint;

        const votingStatus = '{{ $votingStatus }}';
        let hasVotedParty = false;
        let hasVotedYesno = false;

        // Check vote status from server
        async function checkVoteStatus() {
            try {
                const response = await fetch('/check-vote-status', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ device_fingerprint: deviceFingerprint })
                });
                const data = await response.json();
                
                if (data.has_voted_party) {
                    hasVotedParty = true;
                    localStorage.setItem('bd_election_voted_party', 'true');
                    showPartyVoted();
                }
                if (data.has_voted_yesno) {
                    hasVotedYesno = true;
                    localStorage.setItem('bd_election_voted_yesno', 'true');
                    showYesnoVoted();
                }
            } catch (error) {
                console.error('Error checking vote status:', error);
            }
        }

        function showPartyVoted() {
            document.getElementById('partyVotedBadge').style.display = 'flex';
            document.querySelectorAll('.party-card').forEach(card => {
                card.classList.add('disabled');
            });
        }

        function showYesnoVoted() {
            document.getElementById('yesnoVotedBadge').style.display = 'flex';
            document.querySelectorAll('.yesno-card').forEach(card => {
                card.classList.add('disabled');
            });
        }

        if (hasVotedParty) showPartyVoted();
        if (hasVotedYesno) showYesnoVoted();
        checkVoteStatus();

        // Party card click handler
        document.querySelectorAll('.party-card').forEach(card => {
            card.addEventListener('click', function() {
                if (hasVotedParty || votingStatus !== 'ongoing') return;
                
                const partyId = this.dataset.partyId;
                const partySymbol = this.dataset.partySymbol;
                
                document.getElementById('partyId').value = partyId;
                document.getElementById('selectedPartyName').textContent = partySymbol;
                
                document.querySelectorAll('.party-card').forEach(c => c.classList.remove('selected'));
                this.classList.add('selected');
                
                document.getElementById('partyModal').classList.add('active');
            });
        });

        // Yes/No card click handler
        document.querySelectorAll('.yesno-card').forEach(card => {
            card.addEventListener('click', function() {
                if (hasVotedYesno || votingStatus !== 'ongoing') return;
                
                const vote = this.dataset.vote;
                const voteText = vote === 'yes' ? 'হ্যাঁ 👍' : 'না 👎';
                
                document.getElementById('yesnoVote').value = vote;
                document.getElementById('selectedYesno').textContent = voteText;
                
                document.querySelectorAll('.yesno-card').forEach(c => c.classList.remove('selected'));
                this.classList.add('selected');
                
                document.getElementById('yesnoModal').classList.add('active');
            });
        });

        function closePartyModal() {
            document.getElementById('partyModal').classList.remove('active');
            document.querySelectorAll('.party-card').forEach(c => c.classList.remove('selected'));
        }

        function closeYesnoModal() {
            document.getElementById('yesnoModal').classList.remove('active');
            document.querySelectorAll('.yesno-card').forEach(c => c.classList.remove('selected'));
        }

        // Banned details modal functions
        let bannedVotesData = null;

        async function fetchBannedVotes() {
            try {
                const response = await fetch('/banned-votes-list');
                const data = await response.json();
                bannedVotesData = data;
                return data;
            } catch (error) {
                console.error('Error fetching banned votes:', error);
                return null;
            }
        }

        async function showBannedDetailsModal() {
            const modal = document.getElementById('bannedDetailsModal');
            const listContainer = document.getElementById('bannedDetailsList');
            
            listContainer.innerHTML = '<div style="text-align: center; padding: 20px;"><div class="spinner"></div> লোড হচ্ছে...</div>';
            modal.classList.add('active');
            
            const banned = await fetchBannedVotes();
            
            if (!banned) {
                listContainer.innerHTML = '<p style="text-align: center; color: #888;">ডাটা লোড করা যায়নি</p>';
                return;
            }
            
            let html = '';
            
            if (banned.partyList && banned.partyList.length > 0) {
                html += '<h3 style="color: #ffd700; margin-bottom: 15px;">🌾 বাতিল মার্কা ভোট (' + banned.partyCount + ' টি)</h3>';
                html += '<div style="background: rgba(0,0,0,0.2); padding: 15px; border-radius: 10px; margin-bottom: 20px;">';
                banned.partyList.forEach((vote, i) => {
                    const bdTime = formatBDTime(vote.created_at);
                    html += '<div style="display: flex; justify-content: space-between; align-items: center; padding: 10px; background: rgba(239, 68, 68, 0.1); margin-bottom: 8px; border-radius: 8px; border-left: 4px solid #ef4444;">';
                    html += '<div><span style="font-weight: 600; color: #ffd700;">' + vote.symbol + '</span>';
                    html += '<span style="color: #ef4444; margin-left: 15px;">' + vote.email + '</span>';
                    html += '<span style="color: #666; margin-left: 10px; font-size: 0.85rem;">(' + vote.city + ')</span></div>';
                    html += '<span style="color: #888; font-size: 0.8rem;">' + bdTime + '</span></div>';
                });
                html += '</div>';
            }
            
            if (banned.yesnoList && banned.yesnoList.length > 0) {
                html += '<h3 style="color: #ffd700; margin-bottom: 15px;">📊 বাতিল গণভোট (' + banned.yesnoCount + ' টি)</h3>';
                html += '<div style="background: rgba(0,0,0,0.2); padding: 15px; border-radius: 10px;">';
                banned.yesnoList.forEach((vote, i) => {
                    const icon = vote.vote === 'yes' ? '👍' : '👎';
                    const bdTime = formatBDTime(vote.created_at);
                    html += '<div style="display: flex; justify-content: space-between; align-items: center; padding: 10px; background: rgba(239, 68, 68, 0.1); margin-bottom: 8px; border-radius: 8px; border-left: 4px solid #ef4444;">';
                    html += '<div><span style="font-weight: 600;">' + icon + ' ' + vote.vote_label + '</span>';
                    html += '<span style="color: #ef4444; margin-left: 15px;">' + vote.email + '</span>';
                    html += '<span style="color: #666; margin-left: 10px; font-size: 0.85rem;">(' + vote.city + ')</span></div>';
                    html += '<span style="color: #888; font-size: 0.8rem;">' + bdTime + '</span></div>';
                });
                html += '</div>';
            }
            
            if (!html) {
                html = '<p style="text-align: center; color: #888;">কোনো বাতিল ভোট নেই</p>';
            }
            
            listContainer.innerHTML = html;
        }

        function closeBannedDetailsModal() {
            document.getElementById('bannedDetailsModal').classList.remove('active');
        }

        function formatBDTime(dateStr) {
            // Server already returns formatted BD time
            return dateStr;
        }

        // Close banned modal on click outside
        const bannedModal = document.getElementById('bannedDetailsModal'); if (bannedModal) { bannedModal.addEventListener('click', function(e) { if (e.target === this) closeBannedDetailsModal(); }); }

        // Party vote form submission
        document.getElementById('partyVoteForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const submitBtn = document.getElementById('partySubmitBtn');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner"></span> অপেক্ষা করুন...';
            
            try {
                const response = await fetch('/vote-party', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        party_id: document.getElementById('partyId').value,
                        device_fingerprint: deviceFingerprint,
                        phone: document.getElementById('partyPhone').value,
                        email: document.getElementById('partyEmail').value,
                        district: document.getElementById('partyDistrict').value
                    })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    localStorage.setItem('bd_election_voted_party', 'true');
                    hasVotedParty = true;
                    showToast(data.message, 'success');
                    closePartyModal();
                    showPartyVoted();
                    updateResults();
                } else {
                    showToast(data.message, 'error');
                }
            } catch (error) {
                showToast('একটি ত্রুটি হয়েছে। আবার চেষ্টা করুন।', 'error');
            } finally {
                submitBtn.disabled = false;
                submitBtn.textContent = 'ভোট দিন';
            }
        });

        // Yes/No vote form submission
        document.getElementById('yesnoVoteForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const submitBtn = document.getElementById('yesnoSubmitBtn');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner"></span> অপেক্ষা করুন...';
            
            try {
                const response = await fetch('/vote-yesno', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        vote: document.getElementById('yesnoVote').value,
                        device_fingerprint: deviceFingerprint,
                        phone: document.getElementById('yesnoPhone').value,
                        email: document.getElementById('yesnoEmail').value,
                        district: document.getElementById('yesnoDistrict').value
                    })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    localStorage.setItem('bd_election_voted_yesno', 'true');
                    hasVotedYesno = true;
                    showToast(data.message, 'success');
                    closeYesnoModal();
                    showYesnoVoted();
                    updateResults();
                } else {
                    showToast(data.message, 'error');
                }
            } catch (error) {
                showToast('একটি ত্রুটি হয়েছে। আবার চেষ্টা করুন।', 'error');
            } finally {
                submitBtn.disabled = false;
                submitBtn.textContent = 'ভোট দিন';
            }
        });

        function showToast(message, type) {
            const toast = document.getElementById('toast');
            toast.textContent = message;
            toast.className = 'toast ' + type + ' show';
            
            setTimeout(() => {
                toast.classList.remove('show');
            }, 4000);
        }

        // Live results update
        async function updateResults() {
            try {
                const response = await fetch('/live-results');
                const data = await response.json();
                
                // Update party votes
                document.getElementById('totalPartyVotes').textContent = data.total_party_votes.toLocaleString();
                
                data.parties.forEach(party => {
                    const card = document.querySelector(`.party-card[data-party-id="${party.id}"]`);
                    if (card) {
                        const progressFill = card.querySelector('.progress-fill');
                        const countSpan = card.querySelector('.count');
                        const percentSpan = card.querySelector('.percentage');
                        
                        const percentage = data.total_party_votes > 0 ? (party.vote_count / data.total_party_votes) * 100 : 0;
                        
                        progressFill.style.width = percentage + '%';
                        countSpan.textContent = party.vote_count.toLocaleString() + ' ভোট';
                        percentSpan.textContent = percentage.toFixed(1) + '%';
                    }
                });

                // Update yes/no votes
                document.getElementById('totalYesnoVotes').textContent = data.total_yesno_votes.toLocaleString();
                document.getElementById('yesCount').textContent = data.yes_votes.toLocaleString();
                document.getElementById('noCount').textContent = data.no_votes.toLocaleString();
                
                const yesPercentage = data.total_yesno_votes > 0 ? (data.yes_votes / data.total_yesno_votes) * 100 : 0;
                const noPercentage = data.total_yesno_votes > 0 ? (data.no_votes / data.total_yesno_votes) * 100 : 0;
                
                document.getElementById('yesPercentage').textContent = yesPercentage.toFixed(1) + '%';
                document.getElementById('noPercentage').textContent = noPercentage.toFixed(1) + '%';

                // Update banned votes display
                const bannedParty = data.banned_party_votes || 0;
                const bannedYesno = data.banned_yesno_votes || 0;
                const totalBanned = bannedParty + bannedYesno;
                
                const bannedInfoEl = document.getElementById('bannedVotesInfo');
                if (bannedInfoEl) {
                    if (totalBanned > 0) {
                        bannedInfoEl.style.display = 'block';
                        document.getElementById('bannedPartyVotesCount').textContent = bannedParty;
                        document.getElementById('bannedYesnoVotesCount').textContent = bannedYesno;
                        document.getElementById('bannedTotalVotes').textContent = totalBanned;
                    } else {
                        bannedInfoEl.style.display = 'none';
                    }
                }
                
            } catch (error) {
                console.error('Error updating results:', error);
            }
        }

        // Update results every 5 seconds
        setInterval(updateResults, 5000);

        // Close modal on outside click
        document.getElementById('partyModal').addEventListener('click', function(e) {
            if (e.target === this) closePartyModal();
        });
        document.getElementById('yesnoModal').addEventListener('click', function(e) {
            if (e.target === this) closeYesnoModal();
        });

        // Countdown Timer
        function updateCountdown() {
            const endTime = new Date('2026-02-10T15:00:00+06:00').getTime();
            const now = new Date().getTime();
            const distance = endTime - now;

            if (distance <= 0) {
                // Time's up
                const countdownTimer = document.getElementById('countdownTimer');
                if (countdownTimer) {
                    countdownTimer.innerHTML = '<div style="font-size: 1.5rem; color: var(--secondary);">⏰ ভোটিং সময় শেষ!</div>';
                }
                return;
            }

            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            const daysEl = document.getElementById('countDays');
            const hoursEl = document.getElementById('countHours');
            const minutesEl = document.getElementById('countMinutes');
            const secondsEl = document.getElementById('countSeconds');

            if (daysEl) daysEl.textContent = days;
            if (hoursEl) hoursEl.textContent = hours;
            if (minutesEl) minutesEl.textContent = minutes;
            if (secondsEl) secondsEl.textContent = seconds;
        }

        // Start countdown
        updateCountdown();
        setInterval(updateCountdown, 1000);

        // লোকেশন ম্যাট্রিক্স আপডেট
        async function updateLocationMatrix() {
            try {
                const response = await fetch('/location-stats');
                const data = await response.json();
                
                let html = '';
                
                if (data.party_location_stats.length > 0) {
                    html += '<div style="margin-bottom: 30px;">';
                    html += '<h3 style="color: var(--gold); margin-bottom: 15px;">🗳️ মার্কা পোল - এলাকা ভিত্তিক</h3>';
                    html += '<div style="overflow-x: auto;"><table style="width: 100%; border-collapse: collapse; background: var(--glass); border-radius: 10px; overflow: hidden;">';
                    html += '<thead><tr style="background: linear-gradient(135deg, var(--primary), var(--secondary));">';
                    html += '<th style="padding: 15px; text-align: left; color: white;">📍 এলাকা</th>';
                    html += '<th style="padding: 15px; text-align: center; color: white;">🌾 ধানের শীষ</th>';
                    html += '<th style="padding: 15px; text-align: center; color: white;">⚖️ দাঁড়িপাল্লা</th>';
                    html += '<th style="padding: 15px; text-align: center; color: white;">মোট</th>';
                    html += '</tr></thead><tbody>';
                    
                    data.party_location_stats.forEach((item, index) => {
                        const bgColor = index % 2 === 0 ? 'rgba(255,255,255,0.05)' : 'transparent';
                        html += `<tr style="background: ${bgColor}; border-bottom: 1px solid rgba(255,255,255,0.1);">`;
                        html += `<td style="padding: 12px 15px; color: var(--light);">${item.region}</td>`;
                        html += `<td style="padding: 12px 15px; text-align: center; color: #E31837; font-weight: 600;">${item.parties['ধানের শীষ'] || 0}</td>`;
                        html += `<td style="padding: 12px 15px; text-align: center; color: #228B22; font-weight: 600;">${item.parties['দাঁড়িপাল্লা'] || 0}</td>`;
                        html += `<td style="padding: 12px 15px; text-align: center; color: var(--gold); font-weight: 700;">${item.total_votes}</td>`;
                        html += '</tr>';
                    });
                    
                    html += '</tbody></table></div></div>';
                }
                
                if (data.yesno_location_stats.length > 0) {
                    html += '<div>';
                    html += '<h3 style="color: var(--gold); margin-bottom: 15px;">📊 গণভোট - এলাকা ভিত্তিক</h3>';
                    html += '<div style="overflow-x: auto;"><table style="width: 100%; border-collapse: collapse; background: var(--glass); border-radius: 10px; overflow: hidden;">';
                    html += '<thead><tr style="background: linear-gradient(135deg, #00c853, #228B22);">';
                    html += '<th style="padding: 15px; text-align: left; color: white;">📍 এলাকা</th>';
                    html += '<th style="padding: 15px; text-align: center; color: white;">👍 হ্যাঁ</th>';
                    html += '<th style="padding: 15px; text-align: center; color: white;">👎 না</th>';
                    html += '<th style="padding: 15px; text-align: center; color: white;">মোট</th>';
                    html += '</tr></thead><tbody>';
                    
                    data.yesno_location_stats.forEach((item, index) => {
                        const bgColor = index % 2 === 0 ? 'rgba(255,255,255,0.05)' : 'transparent';
                        html += `<tr style="background: ${bgColor}; border-bottom: 1px solid rgba(255,255,255,0.1);">`;
                        html += `<td style="padding: 12px 15px; color: var(--light);">${item.region}</td>`;
                        html += `<td style="padding: 12px 15px; text-align: center; color: #00c853; font-weight: 600;">${item.yes}</td>`;
                        html += `<td style="padding: 12px 15px; text-align: center; color: var(--secondary); font-weight: 600;">${item.no}</td>`;
                        html += `<td style="padding: 12px 15px; text-align: center; color: var(--gold); font-weight: 700;">${item.total}</td>`;
                        html += '</tr>';
                    });
                    
                    html += '</tbody></table></div></div>';
                }
                
                if (data.party_location_stats.length === 0 && data.yesno_location_stats.length === 0) {
                    html = '<div style="text-align: center; padding: 40px; color: var(--gray);"><div style="font-size: 3rem; margin-bottom: 15px;">📭</div>এখনও কোনো ভোট পড়েনি</div>';
                }
                
                document.getElementById('locationMatrix').innerHTML = html;
                
            } catch (error) {
                console.error('Error updating location matrix:', error);
                document.getElementById('locationMatrix').innerHTML = '<div style="text-align: center; padding: 40px; color: var(--gray);">লোকেশন ডাটা লোড হচ্ছে...</div>';
            }
        }

        // Initial load and update every 5 seconds
        updateLocationMatrix();
        setInterval(updateLocationMatrix, 5000);
    </script>
</body>
</html>
