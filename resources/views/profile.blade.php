@extends('layouts.app')

@section('title', 'ملفي الشخصي')

@section('content')
<div class="profile-container">

    {{-- Notification Alerts --}}
    @if(session('success'))
        <div class="alert alert-success animate-fade-in" role="alert">
            <span class="alert-icon">✨</span>
            <div class="alert-content">
                <p>{{ session('success') }}</p>
            </div>
            <button class="alert-close" onclick="this.parentElement.remove()" aria-label="إغلاق">&times;</button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger animate-fade-in" role="alert">
            <span class="alert-icon">⚠️</span>
            <div class="alert-content">
                <p class="alert-title">حدثت بعض الأخطاء:</p>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            <button class="alert-close" onclick="this.parentElement.remove()" aria-label="إغلاق">&times;</button>
        </div>
    @endif

    {{-- Level and Progress PHP Logic --}}
    @php
        $points = $user->total_points;
        $levels = [
            ['name' => 'مبتدئ', 'min' => 0, 'max' => 1000, 'badge' => '🌱', 'color' => '#19c76f', 'class' => 'lvl-green'],
            ['name' => 'هاوي', 'min' => 1000, 'max' => 3000, 'badge' => '🔥', 'color' => '#ff9e13', 'class' => 'lvl-orange'],
            ['name' => 'منافس', 'min' => 3000, 'max' => 7000, 'badge' => '🎯', 'color' => '#1877ff', 'class' => 'lvl-blue'],
            ['name' => 'محترف', 'min' => 7000, 'max' => 15000, 'badge' => '⚡', 'color' => '#6f35ff', 'class' => 'lvl-purple'],
            ['name' => 'أسطورة', 'min' => 15000, 'max' => 999999, 'badge' => '👑', 'color' => '#ffd13b', 'class' => 'lvl-gold'],
        ];

        $currentLevel = null;
        $nextLevel = null;
        $currentLevelIndex = 0;
        foreach ($levels as $index => $level) {
            if ($points >= $level['min'] && $points < $level['max']) {
                $currentLevel = $level;
                $currentLevelIndex = $index;
                $nextLevel = $levels[$index + 1] ?? null;
                break;
            }
        }
        if (!$currentLevel) {
            $currentLevel = end($levels);
            $currentLevelIndex = count($levels) - 1;
        }

        $levelProgress = 100;
        $pointsNeeded = 0;
        if ($nextLevel) {
            $range = $nextLevel['min'] - $currentLevel['min'];
            $earned = $points - $currentLevel['min'];
            $levelProgress = min(100, max(0, ($earned / $range) * 100));
            $pointsNeeded = $nextLevel['min'] - $points;
        }

        $completedGamesCount = $progress->count();
        $streakCount = $user->current_streak;

        $achievements = [
            [
                'id' => 'first_game',
                'title' => 'أول الغيث',
                'desc' => 'أكملت أول لعبة لك بنجاح',
                'icon' => '🌱',
                'unlocked' => $completedGamesCount >= 1
            ],
            [
                'id' => 'streak_3',
                'title' => 'شعلة النشاط',
                'desc' => 'حافظت على حماسك لمدة 3 أيام متتالية',
                'icon' => '🔥',
                'unlocked' => $streakCount >= 3
            ],
            [
                'id' => 'points_500',
                'title' => 'جامع النجوم',
                'desc' => 'جمعت أكثر من 500 نقطة',
                'icon' => '⭐',
                'unlocked' => $points >= 500
            ],
            [
                'id' => 'points_5000',
                'title' => 'عضو النخبة',
                'desc' => 'وصلت إلى نادي الـ 5000 نقطة',
                'icon' => '👑',
                'unlocked' => $points >= 5000
            ],
            [
                'id' => 'first_completion',
                'title' => 'السبّاق والوصول الأول',
                'desc' => 'كنت أول من يكمل إحدى ألعاب المنصة',
                'icon' => '🏆',
                'unlocked' => $progress->contains('is_first_completion', true)
            ]
        ];

        $unlockedAchievementsCount = collect($achievements)->where('unlocked', true)->count();
    @endphp

    {{-- Profile Hero Banner --}}
    <header class="profile-hero" aria-label="ترويسة الملف الشخصي">
        <div class="hero-bg-pattern"></div>
        <div class="hero-content">
            <div class="avatar-container {{ $currentLevel['class'] }}">
                <div class="avatar-glow"></div>
                <div class="avatar-inner">
                    @if($user->avatar)
                        <img src="{{ $user->avatar }}" alt="{{ $user->name }}" class="avatar-preview-img" id="hero-avatar-img" />
                    @else
                        <span class="avatar-letter-placeholder" id="hero-avatar-letter">{{ mb_substr($user->name, 0, 1) }}</span>
                    @endif
                </div>
                <div class="status-indicator" title="نشط الآن" aria-label="نشط"></div>
            </div>
            
            <div class="user-meta-details">
                <div class="user-rank-badge" style="background-color: {{ $currentLevel['color'] }}15; color: {{ $currentLevel['color'] }}; border: 1px solid {{ $currentLevel['color'] }}40;">
                    <span>{{ $currentLevel['badge'] }}</span>
                    <strong>{{ $currentLevel['name'] }}</strong>
                </div>
                <h1 class="user-display-name">{{ $user->name }}</h1>
                <p class="user-email-address">{{ $user->email }}</p>
                <div class="user-timeline">
                    <span class="timeline-icon">📅</span>
                    <span>عضو منذ {{ $user->created_at ? $user->created_at->format('M Y') : 'مارس 2026' }}</span>
                </div>
            </div>

            <div class="hero-actions">
                <button type="button" class="btn btn-secondary share-profile-btn" id="share-profile-btn" onclick="copyProfileLink()">
                    <span class="btn-icon">🔗</span>
                    <span>مشاركة الملف</span>
                </button>
            </div>
        </div>
    </header>

    {{-- Tabs Navigation --}}
    <nav class="profile-tabs" aria-label="تبويبات الملف الشخصي">
        <button type="button" class="tab-btn active" data-tab="overview-tab" id="btn-overview-tab">
            <span class="tab-icon">📊</span>
            <span>لوحة التحكم</span>
        </button>
        <button type="button" class="tab-btn" data-tab="games-tab" id="btn-games-tab">
            <span class="tab-icon">🎯</span>
            <span>الألعاب المكتملة</span>
            <span class="tab-badge">{{ $completedGamesCount }}</span>
        </button>
        <button type="button" class="tab-btn" data-tab="settings-tab" id="btn-settings-tab">
            <span class="tab-icon">⚙️</span>
            <span>تعديل الحساب</span>
        </button>
    </nav>

    {{-- Tab Panels --}}
    <div class="profile-tab-content">
        
        {{-- Overview Panel --}}
        <section class="tab-panel active" id="overview-tab" aria-labelledby="btn-overview-tab">
            {{-- Level Gauge / XP Progress --}}
            <div class="level-progress-card card">
                <div class="level-card-header">
                    <div>
                        <span class="level-number-badge">مستوى {{ $currentLevelIndex + 1 }}</span>
                        <h2 class="level-title">ترقيتك الحالية: {{ $currentLevel['name'] }}</h2>
                    </div>
                    <span class="level-badge-large">{{ $currentLevel['badge'] }}</span>
                </div>

                <div class="xp-bar-container">
                    <div class="xp-bar-labels">
                        <span>{{ number_format($points) }} نقطة</span>
                        @if($nextLevel)
                            <span>{{ number_format($nextLevel['min']) }} نقطة للمستوى التالي</span>
                        @else
                            <span>الحد الأقصى للمستوى 👑</span>
                        @endif
                    </div>
                    <div class="xp-progress-bar" aria-valuenow="{{ $levelProgress }}" aria-valuemin="0" aria-valuemax="100">
                        <span class="xp-progress-fill" style="width: {{ $levelProgress }}%; background: linear-gradient(90deg, {{ $currentLevel['color'] }}, var(--violet));"></span>
                    </div>
                    @if($nextLevel)
                        <p class="xp-remaining-text">متبقي لك <strong>{{ number_format($pointsNeeded) }}</strong> نقطة لتبلغ مستوى <strong>{{ $nextLevel['name'] }}</strong>.</p>
                    @else
                        <p class="xp-remaining-text">لقد بلغت القمة! أنت أسطورة حقيقية بالمنصة ✨</p>
                    @endif
                </div>
            </div>

            {{-- Stats Grid --}}
            <div class="stats-grid">
                <div class="stat-card card">
                    <div class="stat-icon-wrapper score-purple">
                        <span class="stat-icon-emoji">⭐</span>
                    </div>
                    <div class="stat-details">
                        <span class="stat-value">{{ number_format($points) }}</span>
                        <span class="stat-label">مجموع النقاط</span>
                    </div>
                </div>

                <div class="stat-card card">
                    <div class="stat-icon-wrapper streak-orange">
                        <span class="stat-icon-emoji">🔥</span>
                    </div>
                    <div class="stat-details">
                        <span class="stat-value">{{ $streakCount }}</span>
                        <span class="stat-label">سلسلة الأيام متتالية</span>
                    </div>
                </div>

                <div class="stat-card card">
                    <div class="stat-icon-wrapper games-blue">
                        <span class="stat-icon-emoji">🎮</span>
                    </div>
                    <div class="stat-details">
                        <span class="stat-value">{{ $completedGamesCount }}</span>
                        <span class="stat-label">ألعاب مكتملة</span>
                    </div>
                </div>
            </div>

            {{-- Achievements List --}}
            <div class="achievements-section card">
                <div class="section-header">
                    <div>
                        <h2 class="section-title-custom">الإنجازات والأوسمة</h2>
                        <p class="section-desc-custom">الأوسمة الخاصة التي اكتسبتها خلال مسيرتك بالمنصة</p>
                    </div>
                    <span class="achievements-counter">{{ $unlockedAchievementsCount }} / {{ count($achievements) }}</span>
                </div>

                <div class="achievements-grid">
                    @foreach($achievements as $ach)
                        <div class="achievement-item {{ $ach['unlocked'] ? 'unlocked' : 'locked' }}" title="{{ $ach['unlocked'] ? 'مفتوح!' : 'مقفل' }}">
                            <div class="achievement-badge">
                                <span class="achievement-emoji">{{ $ach['icon'] }}</span>
                                @if(!$ach['unlocked'])
                                    <span class="lock-overlay">🔒</span>
                                @endif
                            </div>
                            <h3 class="achievement-name">{{ $ach['title'] }}</h3>
                            <p class="achievement-desc">{{ $ach['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Completed Games Panel --}}
        <section class="tab-panel" id="games-tab" aria-labelledby="btn-games-tab">
            <div class="games-filter-bar card">
                <label for="game-search-input" class="search-label">ابحث عن لعبة مكتملة:</label>
                <div class="search-input-wrapper">
                    <span class="search-icon">🔍</span>
                    <input type="text" id="game-search-input" placeholder="اكتب اسم اللعبة..." class="search-input" />
                </div>
            </div>

            <div class="progress-list-container">
                @forelse($progress as $item)
                    <div class="progress-row card" data-game-title="{{ $item->game?->title ?? 'لعبة محذوفة' }}">
                        <div class="progress-game">
                            <span class="progress-icon" aria-hidden="true">{{ $item->game?->icon ?? '🎯' }}</span>
                            <div class="game-details">
                                <h3 class="progress-title">{{ $item->game?->title ?? 'لعبة محذوفة' }}</h3>
                                <p class="progress-date text-muted">
                                    <span>📅</span>
                                    <time datetime="{{ $item->completed_at?->toIso8601String() }}">{{ $item->completed_at?->diffForHumans() }}</time>
                                </p>
                            </div>
                        </div>
                        <div class="progress-meta">
                            <div class="meta-points">
                                <span class="points-label">النقاط الممنوحة:</span>
                                <span class="points-badge-v2">
                                    ⭐ {{ number_format($item->points_awarded) }}
                                </span>
                            </div>
                            <div class="meta-badges">
                                @if($item->is_first_completion)
                                    <span class="first-badge-v2" title="أول إكمال في المنصة لهذه اللعبة">🏅 أول مرة</span>
                                @endif
                                @if($item->score > 0)
                                    <span class="score-badge-v2">النتيجة: {{ $item->score }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="empty-state card text-center text-muted">
                        <div class="empty-state-icon">🎮</div>
                        <p>لم تُكمل أي لعبة بعد بالمنصة.</p>
                        <a href="{{ route('home') }}" class="btn btn-primary start-playing-btn">ابدأ أول تحدي الآن!</a>
                    </div>
                @endforelse
            </div>
        </section>

        {{-- Settings / Edit Profile Panel --}}
        <section class="tab-panel" id="settings-tab" aria-labelledby="btn-settings-tab">
            <div class="card settings-card">
                <h2 class="section-title-custom">تعديل بيانات الحساب</h2>
                <p class="section-desc-custom">قم بتحديث معلوماتك الشخصية أو اختر صورة رمزية جديدة</p>

                <form method="POST" action="{{ route('profile.update') }}" class="settings-form">
                    @csrf
                    
                    {{-- Hidden avatar URL input --}}
                    <input type="hidden" name="avatar" id="selected-avatar-input" value="{{ $user->avatar }}" />

                    {{-- Avatar Picker Section --}}
                    <div class="avatar-picker-section">
                        <label class="form-label-custom">اختر صورتك الرمزية (الأفاتار)</label>
                        <div class="avatar-picker-grid">
                            @php
                                $presetAvatars = [
                                    'Jack', 'Lily', 'Daisy', 'George',
                                    'Oliver', 'Sophia', 'Mia', 'Leo',
                                    'Ruby', 'Toby', 'Felix', 'Luna'
                                ];
                            @endphp
                            @foreach($presetAvatars as $seed)
                                @php
                                    $avatarUrl = "https://api.dicebear.com/7.x/adventurer/svg?seed=" . $seed;
                                    $isSelected = ($user->avatar === $avatarUrl);
                                @endphp
                                <button type="button" class="avatar-option {{ $isSelected ? 'selected' : '' }}" data-avatar-url="{{ $avatarUrl }}" aria-label="أفاتار {{ $seed }}">
                                    <img src="{{ $avatarUrl }}" alt="{{ $seed }}" />
                                    <span class="selected-checkmark">✓</span>
                                </button>
                            @endforeach
                        </div>
                        <div class="avatar-picker-actions">
                            <button type="button" class="btn btn-outline" id="randomize-avatar-btn">
                                <span>🎲</span>
                                <span>توليد صورة عشوائية</span>
                            </button>
                            <p class="picker-help text-muted">يمكنك الاختيار من الشبكة أعلاه، أو توليد صورة عشوائية فريدة ومميزة.</p>
                        </div>
                    </div>

                    {{-- Form Fields Grid --}}
                    <div class="form-fields-grid">
                        <div class="form-group">
                            <label for="name" class="form-label-custom">الاسم الشخصي</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required class="form-input-custom" placeholder="مثال: أحمد العتيبي" />
                        </div>

                        <div class="form-group">
                            <label for="email" class="form-label-custom">البريد الإلكتروني</label>
                            <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required class="form-input-custom" placeholder="ahmed@example.com" />
                        </div>

                        <div class="form-group">
                            <label for="password" class="form-label-custom">كلمة مرور جديدة (اتركها فارغة للإبقاء على الحالية)</label>
                            <input type="password" name="password" id="password" class="form-input-custom" placeholder="••••••••" minlength="8" />
                        </div>

                        <div class="form-group">
                            <label for="password_confirmation" class="form-label-custom">تأكيد كلمة المرور الجديدة</label>
                            <input type="password" name="password_confirmation" id="password_confirmation" class="form-input-custom" placeholder="••••••••" />
                        </div>
                    </div>

                    <div class="form-actions-row">
                        <button type="submit" class="btn btn-primary submit-settings-btn">
                            <span>💾</span>
                            <span>حفظ التعديلات</span>
                        </button>
                    </div>
                </form>
            </div>
        </section>

    </div>

</div>

{{-- Sharing toast alert --}}
<div id="sharing-toast" class="toast-alert" role="status" aria-live="polite">
    <span class="toast-icon">🔗</span>
    <span class="toast-message">تم نسخ رابط ملفك الشخصي بنجاح!</span>
</div>
@endsection

@push('styles')
<style>
/* ══════════════════════════════════════
   Redesigned Profile - Gamer Theme Style
   ══════════════════════════════════════ */
.profile-container {
    max-width: 900px;
    margin: 32px auto;
    padding: 0 16px;
    display: flex;
    flex-direction: column;
    gap: 28px;
    font-family: 'Tajawal', sans-serif;
}

/* --- Alerts Style --- */
.alert {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    padding: 16px 20px;
    border-radius: 16px;
    background: #fff;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.05);
    position: relative;
    border-inline-start: 5px solid transparent;
}
.alert-success {
    border-inline-start-color: var(--green);
    background: linear-gradient(90deg, rgba(25, 199, 111, 0.08), rgba(255, 255, 255, 0.95));
}
.alert-danger {
    border-inline-start-color: var(--pink);
    background: linear-gradient(90deg, rgba(255, 62, 127, 0.08), rgba(255, 255, 255, 0.95));
}
.alert-icon { font-size: 1.4rem; }
.alert-content { flex: 1; }
.alert-content p { margin: 0; font-weight: 800; font-size: 0.95rem; }
.alert-title { margin-bottom: 6px !important; }
.alert-content ul { margin: 0; padding-inline-start: 20px; font-size: 0.88rem; font-weight: 700; color: var(--muted); }
.alert-close {
    border: none;
    background: none;
    font-size: 1.5rem;
    font-weight: 300;
    color: var(--muted);
    cursor: pointer;
    line-height: 1;
    padding: 0;
}
.alert-close:hover { color: var(--ink); }

/* --- Profile Hero Banner --- */
.profile-hero {
    position: relative;
    border-radius: var(--radius);
    padding: 36px 32px;
    background: linear-gradient(135deg, #130a38 0%, #20135d 50%, #4625ac 100%);
    color: #fff;
    overflow: hidden;
    box-shadow: 0 20px 50px rgba(32, 19, 93, 0.25);
    border: 1px solid rgba(255, 255, 255, 0.08);
}
.hero-bg-pattern {
    position: absolute;
    inset: 0;
    background: 
        radial-gradient(circle at 10% 15%, rgba(20, 200, 255, 0.15) 0%, transparent 40%),
        radial-gradient(circle at 90% 85%, rgba(111, 53, 255, 0.2) 0%, transparent 35%),
        repeating-linear-gradient(-45deg, transparent, transparent 15px, rgba(255, 255, 255, 0.015) 15px, rgba(255, 255, 255, 0.015) 16px);
    pointer-events: none;
}
.hero-content {
    position: relative;
    z-index: 2;
    display: flex;
    align-items: center;
    gap: 28px;
    flex-wrap: wrap;
}

/* Avatar Container Level-based glowing and design */
.avatar-container {
    position: relative;
    width: 105px;
    height: 105px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 6px;
    flex-shrink: 0;
}
.avatar-glow {
    position: absolute;
    inset: 0;
    border-radius: 50%;
    opacity: 0.8;
    filter: blur(8px);
    animation: pulseGlow 3s infinite alternate;
}
.avatar-inner {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    overflow: hidden;
    background: #fff;
    z-index: 2;
    border: 3px solid #fff;
    display: flex;
    align-items: center;
    justify-content: center;
}
.avatar-inner img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.avatar-letter-placeholder {
    font-size: 2.5rem;
    font-weight: 900;
    color: #fff;
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, var(--purple), var(--blue));
}
.status-indicator {
    position: absolute;
    bottom: 4px;
    left: 4px;
    width: 18px;
    height: 18px;
    border-radius: 50%;
    background: var(--green);
    border: 3px solid #130a38;
    z-index: 3;
}

/* Level dynamic classes for avatar borders */
.lvl-green { background: linear-gradient(135deg, #19c76f, #33f08c); }
.lvl-green .avatar-glow { background: #19c76f; }
.lvl-orange { background: linear-gradient(135deg, #ff9e13, #ffc166); }
.lvl-orange .avatar-glow { background: #ff9e13; }
.lvl-blue { background: linear-gradient(135deg, #1877ff, #70aeff); }
.lvl-blue .avatar-glow { background: #1877ff; }
.lvl-purple { background: linear-gradient(135deg, #6f35ff, #bd96ff); }
.lvl-purple .avatar-glow { background: #6f35ff; }
.lvl-gold { background: linear-gradient(135deg, #ffd13b, #fff085); }
.lvl-gold .avatar-glow { background: #ffd13b; }

.user-meta-details {
    flex: 1;
    min-width: 200px;
}
.user-rank-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    border-radius: 50px;
    font-size: 0.78rem;
    margin-bottom: 10px;
}
.user-rank-badge strong { font-weight: 800; }
.user-display-name {
    margin: 0 0 6px;
    font-size: 1.8rem;
    font-weight: 900;
    letter-spacing: -0.5px;
}
.user-email-address {
    margin: 0 0 12px;
    font-size: 0.95rem;
    color: rgba(255, 255, 255, 0.7);
    font-weight: 500;
}
.user-timeline {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.82rem;
    color: rgba(255, 255, 255, 0.6);
    font-weight: 700;
}

.hero-actions {
    display: flex;
    align-items: center;
    gap: 12px;
}

/* --- Buttons Style --- */
.btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 22px;
    border-radius: 14px;
    font-family: inherit;
    font-weight: 800;
    font-size: 0.88rem;
    cursor: pointer;
    border: none;
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    white-space: nowrap;
}
.btn-primary {
    background: var(--coral-grad);
    color: #fff;
    box-shadow: 0 8px 20px rgba(11, 107, 83, 0.3);
}
.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 24px rgba(11, 107, 83, 0.4);
}
.btn-secondary {
    background: rgba(255, 255, 255, 0.12);
    color: #fff;
    border: 1px solid rgba(255, 255, 255, 0.16);
    backdrop-filter: blur(8px);
}
.btn-secondary:hover {
    background: rgba(255, 255, 255, 0.18);
    transform: translateY(-2px);
}
.btn-outline {
    background: #fff;
    color: var(--ink);
    border: 2px solid var(--line);
}
.btn-outline:hover {
    background: var(--bg);
    border-color: #cbd2ff;
}

/* --- Tabbed Navigation --- */
.profile-tabs {
    display: flex;
    background: rgba(255, 255, 255, 0.8);
    border: 1px solid var(--line);
    border-radius: 20px;
    padding: 6px;
    gap: 6px;
    backdrop-filter: blur(12px);
    box-shadow: var(--soft);
}
.tab-btn {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 14px 10px;
    border: none;
    background: none;
    border-radius: 14px;
    font-family: inherit;
    font-weight: 800;
    color: var(--muted);
    cursor: pointer;
    font-size: 0.95rem;
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
}
.tab-btn:hover {
    background: rgba(11, 107, 83, 0.05);
    color: var(--coral);
}
.tab-btn.active {
    background: #fff;
    color: #0B6B53;
    box-shadow: 0 6px 18px rgba(30, 45, 90, 0.06);
    border: 1px solid rgba(11, 107, 83, 0.12);
}
.tab-badge {
    background: rgba(11, 107, 83, 0.1);
    color: #0B6B53;
    font-size: 0.72rem;
    padding: 2px 8px;
    border-radius: 50px;
    font-weight: 900;
}
.tab-btn.active .tab-badge {
    background: #0B6B53;
    color: #fff;
}

/* --- Tab Panels --- */
.tab-panel {
    display: none;
    flex-direction: column;
    gap: 24px;
}
.tab-panel.active {
    display: flex;
    animation: slideUpFade 0.35s ease-out;
}

/* --- Cards Common --- */
.card {
    background: #fff;
    border: 1px solid var(--line);
    border-radius: var(--radius);
    padding: 24px;
    box-shadow: var(--soft);
}

/* Level Progress Card */
.level-progress-card {
    display: flex;
    flex-direction: column;
    gap: 20px;
    background: linear-gradient(145deg, #fff 0%, #f9fbff 100%);
    border-color: rgba(111, 53, 255, 0.15);
}
.level-card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.level-number-badge {
    font-size: 0.75rem;
    font-weight: 800;
    color: var(--purple);
    background: rgba(111, 53, 255, 0.1);
    padding: 4px 10px;
    border-radius: 50px;
    margin-bottom: 6px;
    display: inline-block;
}
.level-title {
    margin: 0;
    font-size: 1.25rem;
    font-weight: 900;
}
.level-badge-large {
    font-size: 2.8rem;
    line-height: 1;
    filter: drop-shadow(0 8px 12px rgba(0, 0, 0, 0.1));
}

.xp-bar-container {
    display: flex;
    flex-direction: column;
    gap: 8px;
}
.xp-bar-labels {
    display: flex;
    justify-content: space-between;
    font-size: 0.8rem;
    font-weight: 800;
    color: var(--muted);
}
.xp-progress-bar {
    height: 12px;
    background: #eef1fa;
    border-radius: 999px;
    overflow: hidden;
    position: relative;
}
.xp-progress-fill {
    display: block;
    height: 100%;
    border-radius: 999px;
    transition: width 0.8s cubic-bezier(0.4, 0, 0.2, 1);
}
.xp-remaining-text {
    margin: 4px 0 0;
    font-size: 0.82rem;
    color: var(--muted);
    font-weight: 700;
}
.xp-remaining-text strong {
    color: var(--ink);
    font-weight: 900;
}

/* Stats Cards Grid */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 16px;
}
.stat-card {
    display: flex;
    align-items: center;
    gap: 16px;
    transition: transform 0.22s, box-shadow 0.22s;
}
.stat-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--shadow);
}
.stat-icon-wrapper {
    width: 52px;
    height: 52px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.6rem;
}
.score-purple { background: rgba(111, 53, 255, 0.1); color: var(--purple); }
.streak-orange { background: rgba(255, 158, 19, 0.1); color: var(--orange); }
.games-blue { background: rgba(24, 119, 255, 0.1); color: var(--blue); }

.stat-details {
    display: flex;
    flex-direction: column;
}
.stat-value {
    font-size: 1.6rem;
    font-weight: 900;
    line-height: 1.1;
    color: var(--ink);
}
.stat-label {
    font-size: 0.8rem;
    font-weight: 800;
    color: var(--muted);
}

/* Achievements Section */
.achievements-section {
    background: #fff;
}
.section-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    border-bottom: 1px solid var(--line);
    padding-bottom: 16px;
    margin-bottom: 20px;
}
.section-title-custom {
    margin: 0 0 4px;
    font-size: 1.15rem;
    font-weight: 900;
}
.section-desc-custom {
    margin: 0;
    font-size: 0.82rem;
    color: var(--muted);
    font-weight: 700;
}
.achievements-counter {
    background: var(--bg);
    border: 1px solid var(--line);
    padding: 6px 12px;
    border-radius: 12px;
    font-size: 0.82rem;
    font-weight: 900;
    color: var(--purple);
}

.achievements-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(135px, 1fr));
    gap: 16px;
}
.achievement-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    padding: 16px 10px;
    background: var(--bg);
    border: 1px solid var(--line);
    border-radius: 18px;
    transition: all 0.2s;
}
.achievement-item.unlocked:hover {
    transform: translateY(-4px);
    background: #fff;
    box-shadow: 0 8px 24px rgba(111, 53, 255, 0.08);
    border-color: rgba(111, 53, 255, 0.25);
}
.achievement-badge {
    position: relative;
    width: 58px;
    height: 58px;
    border-radius: 50%;
    background: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    margin-bottom: 10px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.04);
}
.achievement-item.unlocked .achievement-badge {
    background: linear-gradient(135deg, #fff 0%, #f0ebff 100%);
    border: 2px solid rgba(111, 53, 255, 0.25);
}
.achievement-item.locked {
    opacity: 0.6;
}
.lock-overlay {
    position: absolute;
    bottom: -2px;
    right: -2px;
    font-size: 0.95rem;
    background: #fff;
    border-radius: 50%;
    width: 22px;
    height: 22px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 2px 5px rgba(0,0,0,0.15);
}
.achievement-name {
    margin: 0 0 4px;
    font-size: 0.85rem;
    font-weight: 900;
    color: var(--ink);
}
.achievement-desc {
    margin: 0;
    font-size: 0.72rem;
    line-height: 1.4;
    color: var(--muted);
    font-weight: 700;
}

/* --- Completed Games List --- */
.games-filter-bar {
    display: flex;
    flex-direction: column;
    gap: 8px;
    padding: 18px 24px;
}
.search-label {
    font-size: 0.85rem;
    font-weight: 800;
    color: var(--ink);
}
.search-input-wrapper {
    position: relative;
}
.search-icon {
    position: absolute;
    top: 50%;
    right: 16px;
    transform: translateY(-50%);
    font-size: 1.1rem;
    pointer-events: none;
}
.search-input {
    width: 100%;
    height: 48px;
    border-radius: 14px;
    border: 2px solid var(--line);
    background: var(--bg);
    padding: 0 42px 0 16px;
    font-family: inherit;
    font-size: 0.92rem;
    font-weight: 700;
    color: var(--ink);
    transition: all 0.2s;
    outline: none;
}
.search-input:focus {
    border-color: #cbd2ff;
    background: #fff;
    box-shadow: 0 0 0 4px rgba(111, 53, 255, 0.08);
}

.progress-list-container {
    display: flex;
    flex-direction: column;
    gap: 12px;
}
.progress-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    padding: 20px 24px;
    transition: transform 0.18s, border-color 0.18s;
}
.progress-row:hover {
    transform: translateY(-2px);
    border-color: #cbd2ff;
}
.progress-game {
    display: flex;
    align-items: center;
    gap: 16px;
    min-width: 0;
}
.progress-icon {
    font-size: 2.2rem;
    line-height: 1;
    filter: drop-shadow(0 4px 8px rgba(0,0,0,0.06));
}
.game-details {
    min-width: 0;
}
.progress-title {
    font-size: 1.05rem;
    font-weight: 900;
    margin: 0 0 4px;
    color: var(--ink);
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
.progress-date {
    margin: 0;
    font-size: 0.78rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 4px;
}

.progress-meta {
    display: flex;
    align-items: flex-end;
    gap: 14px;
    flex-wrap: wrap;
    justify-content: flex-end;
}
.meta-points {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 4px;
}
.points-label {
    font-size: 0.72rem;
    font-weight: 800;
    color: var(--muted);
}
.points-badge-v2 {
    font-size: 0.95rem;
    font-weight: 900;
    color: #b07800;
    background: rgba(255, 209, 59, 0.14);
    padding: 6px 14px;
    border-radius: 50px;
    border: 1px solid rgba(255, 209, 59, 0.35);
}
.meta-badges {
    display: flex;
    gap: 6px;
}
.first-badge-v2 {
    font-size: 0.75rem;
    background: rgba(25, 199, 111, 0.1);
    color: #0e8547;
    border: 1px solid rgba(25, 199, 111, 0.25);
    padding: 4px 10px;
    border-radius: 50px;
    font-weight: 800;
}
.score-badge-v2 {
    font-size: 0.75rem;
    background: rgba(111, 53, 255, 0.08);
    color: #4a19c5;
    border: 1px solid rgba(111, 53, 255, 0.2);
    padding: 4px 10px;
    border-radius: 50px;
    font-weight: 800;
}

.empty-state {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    padding: 48px 32px;
}
.empty-state-icon {
    font-size: 3rem;
    margin-bottom: 12px;
    opacity: 0.6;
}
.empty-state p {
    font-size: 0.95rem;
    font-weight: 700;
    margin: 0 0 20px;
}
.start-playing-btn {
    background: linear-gradient(135deg, var(--blue), var(--cyan));
    color: #fff;
    text-decoration: none;
    box-shadow: 0 8px 20px rgba(24, 119, 255, 0.25);
}

/* --- Settings Panel Form --- */
.settings-card {
    background: #fff;
}
.settings-form {
    display: flex;
    flex-direction: column;
    gap: 28px;
    margin-top: 24px;
}

/* Avatar Picker Custom Style */
.avatar-picker-section {
    display: flex;
    flex-direction: column;
    gap: 12px;
}
.avatar-picker-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(76px, 1fr));
    gap: 10px;
    padding: 10px;
    background: var(--bg);
    border: 1px solid var(--line);
    border-radius: 18px;
}
.avatar-option {
    position: relative;
    aspect-ratio: 1;
    border-radius: 14px;
    background: #fff;
    border: 2px solid transparent;
    padding: 4px;
    cursor: pointer;
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    display: flex;
    align-items: center;
    justify-content: center;
}
.avatar-option img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    border-radius: 10px;
}
.avatar-option:hover {
    transform: scale(1.08);
    border-color: rgba(111, 53, 255, 0.3);
}
.avatar-option.selected {
    border-color: var(--purple);
    background: rgba(111, 53, 255, 0.05);
    transform: scale(1.04);
}
.selected-checkmark {
    position: absolute;
    top: -4px;
    right: -4px;
    background: var(--purple);
    color: #fff;
    width: 18px;
    height: 18px;
    border-radius: 50%;
    font-size: 0.65rem;
    font-weight: bold;
    display: none;
    align-items: center;
    justify-content: center;
    box-shadow: 0 2px 4px rgba(0,0,0,0.15);
}
.avatar-option.selected .selected-checkmark {
    display: flex;
}
.avatar-picker-actions {
    display: flex;
    align-items: center;
    gap: 16px;
    flex-wrap: wrap;
}
.picker-help {
    margin: 0;
    font-size: 0.78rem;
    font-weight: 700;
    flex: 1;
    min-width: 200px;
}

/* Form Fields */
.form-fields-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 20px;
}
.form-group {
    display: flex;
    flex-direction: column;
    gap: 8px;
}
.form-label-custom {
    font-size: 0.85rem;
    font-weight: 800;
    color: var(--ink);
}
.form-input-custom {
    height: 48px;
    border-radius: 14px;
    border: 2px solid var(--line);
    background: #fff;
    padding: 0 16px;
    font-family: inherit;
    font-size: 0.92rem;
    font-weight: 700;
    color: var(--ink);
    transition: all 0.2s;
    outline: none;
}
.form-input-custom:focus {
    border-color: #cbd2ff;
    box-shadow: 0 0 0 4px rgba(111, 53, 255, 0.08);
}
.form-actions-row {
    display: flex;
    justify-content: flex-end;
}
.submit-settings-btn {
    padding: 14px 28px;
    font-size: 0.95rem;
}

/* --- Toast Notification Alert --- */
.toast-alert {
    position: fixed;
    bottom: 24px;
    left: 24px;
    z-index: 999;
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 14px 20px;
    background: #130a38;
    color: #fff;
    border-radius: 16px;
    box-shadow: 0 12px 34px rgba(0,0,0,0.18);
    transform: translateY(150px);
    transition: transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    border: 1px solid rgba(255, 255, 255, 0.1);
}
.toast-alert.show {
    transform: translateY(0);
}
.toast-icon { font-size: 1.2rem; }
.toast-message { font-size: 0.88rem; font-weight: 800; }

/* --- Keyframe Animations --- */
@keyframes pulseGlow {
    0% { transform: scale(0.98); opacity: 0.6; }
    100% { transform: scale(1.03); opacity: 0.9; }
}
@keyframes slideUpFade {
    0% { opacity: 0; transform: translateY(14px); }
    100% { opacity: 1; transform: translateY(0); }
}
.animate-fade-in {
    animation: slideUpFade 0.3s ease-out;
}

/* --- Responsive Media Queries --- */
@media (max-width: 650px) {
    .hero-content {
        flex-direction: column;
        text-align: center;
    }
    .user-timeline {
        justify-content: center;
    }
    .hero-actions {
        width: 100%;
        justify-content: center;
    }
    .profile-tabs {
        flex-direction: column;
    }
    .tab-btn {
        padding: 12px;
    }
    .progress-row {
        flex-direction: column;
        align-items: flex-start;
        gap: 14px;
    }
    .progress-meta {
        width: 100%;
        flex-direction: row;
        justify-content: space-between;
        align-items: center;
        border-top: 1px solid #f0f2fa;
        padding-top: 12px;
    }
    .meta-points {
        align-items: flex-start;
    }
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    // --- Tabs Switching Logic ---
    const tabs = document.querySelectorAll('.tab-btn');
    const panels = document.querySelectorAll('.tab-panel');

    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            tabs.forEach(t => t.classList.remove('active'));
            panels.forEach(p => p.classList.remove('active'));

            tab.classList.add('active');
            const panelId = tab.getAttribute('data-tab');
            document.getElementById(panelId).classList.add('active');
        });
    });

    // --- Client-Side Search Game Filter ---
    const searchInput = document.getElementById('game-search-input');
    const gameRows = document.querySelectorAll('.progress-row');

    if (searchInput) {
        searchInput.addEventListener('input', (e) => {
            const query = e.target.value.toLowerCase().trim();
            gameRows.forEach(row => {
                const title = row.getAttribute('data-game-title').toLowerCase();
                if (title.includes(query)) {
                    row.style.display = 'flex';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }

    // --- Avatar Picker Grid Logic ---
    const avatarOptions = document.querySelectorAll('.avatar-option');
    const avatarInput = document.getElementById('selected-avatar-input');
    const heroAvatarImg = document.getElementById('hero-avatar-img');

    avatarOptions.forEach(opt => {
        opt.addEventListener('click', () => {
            avatarOptions.forEach(o => o.classList.remove('selected'));
            opt.classList.add('selected');
            
            const avatarUrl = opt.getAttribute('data-avatar-url');
            avatarInput.value = avatarUrl;
            
            // Dynamically update user avatar in the main hero display
            if (heroAvatarImg) {
                heroAvatarImg.src = avatarUrl;
            } else {
                // If there was only a letter-placeholder, replace placeholder with image tag
                const container = document.querySelector('.avatar-inner');
                if (container) {
                    container.innerHTML = `<img src="${avatarUrl}" alt="Avatar" class="avatar-preview-img" id="hero-avatar-img" />`;
                }
            }
        });
    });

    // --- Random Avatar Generator Button ---
    const randomBtn = document.getElementById('randomize-avatar-btn');
    if (randomBtn) {
        randomBtn.addEventListener('click', () => {
            const randomSeeds = ['Lucky', 'Max', 'Shadow', 'Sasha', 'Pepper', 'Ginger', 'Rocky', 'Coco', 'Angel', 'Sammy', 'Peanut', 'Gizmo', 'Spike', 'Roxy'];
            const randomSeed = randomSeeds[Math.floor(Math.random() * randomSeeds.length)] + Math.floor(Math.random() * 1000);
            
            const styles = ['adventurer', 'bottts', 'fun-emoji', 'pixel-art'];
            const style = styles[Math.floor(Math.random() * styles.length)];
            const avatarUrl = `https://api.dicebear.com/7.x/${style}/svg?seed=${randomSeed}`;
            
            avatarInput.value = avatarUrl;
            
            // Update preview
            const currentHeroImg = document.getElementById('hero-avatar-img');
            if (currentHeroImg) {
                currentHeroImg.src = avatarUrl;
            } else {
                const container = document.querySelector('.avatar-inner');
                if (container) {
                    container.innerHTML = `<img src="${avatarUrl}" alt="Avatar" class="avatar-preview-img" id="hero-avatar-img" />`;
                }
            }
            
            // Remove active grid selection
            avatarOptions.forEach(o => o.classList.remove('selected'));
            
            // Toast alert feedback
            showToast('🎲 تم توليد صورة أفاتار عشوائية جديدة!');
        });
    }
});

// --- Copy Profile Link Logic ---
function copyProfileLink() {
    const profileUrl = window.location.href;
    
    // Fallback if Clipboard API is not available
    if (navigator.clipboard) {
        navigator.clipboard.writeText(profileUrl).then(() => {
            showToast('🔗 تم نسخ رابط ملفك الشخصي بنجاح!');
        }).catch(err => {
            console.error('Failed to copy: ', err);
        });
    } else {
        const tempInput = document.createElement('input');
        tempInput.value = profileUrl;
        document.body.appendChild(tempInput);
        tempInput.select();
        try {
            document.execCommand('copy');
            showToast('🔗 تم نسخ رابط ملفك الشخصي بنجاح!');
        } catch (err) {
            console.error('Fallback copy failed: ', err);
        }
        document.body.removeChild(tempInput);
    }
}

// --- Toast alert trigger ---
function showToast(message) {
    const toast = document.getElementById('sharing-toast');
    const toastMessage = toast.querySelector('.toast-message');
    if (toast) {
        toastMessage.textContent = message;
        toast.classList.add('show');
        setTimeout(() => {
            toast.classList.remove('show');
        }, 3000);
    }
}
</script>
@endpush
