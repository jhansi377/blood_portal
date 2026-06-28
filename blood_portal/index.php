<?php
// ============================================================
// FILE: index.php
// PROJECT: Blood Donor & Emergency Request Portal
// ============================================================
session_start();
require_once 'config/db.php';

// Stats for landing page
$total_donors    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM Donor"))['cnt'];
$total_hospitals = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM Hospital"))['cnt'];
$fulfilled       = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM EmergencyRequest WHERE status='Fulfilled'"))['cnt'];

// Blood availability summary
$avail_result = mysqli_query($conn,
    "SELECT blood_group, SUM(units_available) AS total_units
     FROM BloodInventory GROUP BY blood_group ORDER BY blood_group"
);
$availability = [];
while ($row = mysqli_fetch_assoc($avail_result)) {
    $availability[$row['blood_group']] = intval($row['total_units']);
}
$all_groups = ['A+','A-','B+','B-','AB+','AB-','O+','O-'];

include 'includes/header.php';
?>

<!-- ===== HERO SECTION ===== -->
<section class="hero" id="home">
    <div class="hero-content">
        <div class="hero-badge">❤️ Save Lives Today</div>
        <h1 class="hero-title">Donate Blood.<br>Save Lives.</h1>
        <p class="hero-subtitle">Connect donors with those in need — instantly.<br>
            Every drop counts. Be a hero today.</p>
        <div class="hero-actions">
            <a href="<?= $base ?>/donor/register.php" class="btn btn-hero-primary">🩸 Register as Donor</a>
            <a href="<?= $base ?>/emergency/request.php" class="btn btn-hero-outline">🚨 Request Blood</a>
        </div>
    </div>
    <div class="hero-bg-shapes">
        <div class="hero-circle hero-circle-1"></div>
        <div class="hero-circle hero-circle-2"></div>
        <div class="hero-drop">🩸</div>
    </div>
</section>

<!-- ===== LIVE ACTIVITY TICKER ===== -->
<div class="live-ticker-container">
    <div class="live-ticker-label">LIVE UPDATES</div>
    <div class="live-ticker-content" id="liveTicker">
        <div class="ticker-item">Loading latest activities...</div>
    </div>
</div>

<!-- ===== STATS BAR ===== -->
<section class="stats-bar">
    <div class="stats-container">
        <div class="stat-item">
            <div class="stat-num" id="statDonors" data-target="<?= $total_donors ?>"><?= $total_donors ?></div>
            <div class="stat-lbl">Registered Donors</div>
        </div>
        <div class="stat-divider"></div>
        <div class="stat-item">
            <div class="stat-num" id="statHospitals" data-target="<?= $total_hospitals ?>"><?= $total_hospitals ?></div>
            <div class="stat-lbl">Partner Hospitals</div>
        </div>
        <div class="stat-divider"></div>
        <div class="stat-item">
            <div class="stat-num" id="statFulfilled" data-target="<?= $fulfilled ?>"><?= $fulfilled ?></div>
            <div class="stat-lbl">Requests Fulfilled</div>
        </div>
    </div>
    <div style="text-align: center; color: #64748b; font-size: 0.8rem; margin-top: 10px;">
        <span id="liveStatus">📡 Connected</span> • Last sync: <span id="lastSync">Just now</span>
    </div>
</section>

<!-- ===== HOW IT WORKS ===== -->
<section class="how-it-works" id="how-it-works">
    <div class="section-container">
        <h2 class="section-title">How It Works</h2>
        <p class="section-subtitle">Three simple steps to save a life</p>
        <div class="steps-grid">
            <div class="step-card card">
                <div class="step-number">01</div>
                <div class="step-icon">📝</div>
                <h3>Register as Donor</h3>
                <p>Create your donor profile with your blood group and location. Takes less than 2 minutes.</p>
            </div>
            <div class="step-arrow">→</div>
            <div class="step-card card">
                <div class="step-number">02</div>
                <div class="step-icon">🔍</div>
                <h3>Get Matched</h3>
                <p>Our system matches donors by blood group and city. Patients find you when they need you most.</p>
            </div>
            <div class="step-arrow">→</div>
            <div class="step-card card">
                <div class="step-number">03</div>
                <div class="step-icon">❤️</div>
                <h3>Save a Life</h3>
                <p>Donate at the nearest blood bank. Your single donation can save up to 3 lives.</p>
            </div>
        </div>
    </div>
</section>

<!-- ===== BLOOD AVAILABILITY ===== -->
<section class="availability-section" id="availability">
    <div class="section-container">
        <h2 class="section-title">Current Blood Availability</h2>
        <p class="section-subtitle">Live stock across all partner hospitals</p>
        <div class="avail-mini-grid" id="availabilityGrid">
            <?php
            $bg_colors = [
                'A+'=>'#DC2626','A-'=>'#B91C1C','B+'=>'#2563EB','B-'=>'#1D4ED8',
                'AB+'=>'#7C3AED','AB-'=>'#6D28D9','O+'=>'#059669','O-'=>'#047857'
            ];
            foreach ($all_groups as $group):
                $units = $availability[$group] ?? 0;
                $color = $bg_colors[$group];
            ?>
                <div class="avail-mini-card" id="avail-<?= str_replace(['+','-'], ['plus','minus'], $group) ?>" style="border-top: 4px solid <?= $color ?>;">
                    <div class="avail-mini-group" style="color:<?= $color ?>"><?= $group ?></div>
                    <div class="avail-mini-units"><?= $units ?></div>
                    <div class="avail-mini-label">units</div>
                </div>
            <?php endforeach; ?>
        </div>
        <div style="text-align:center;margin-top:2rem;">
            <a href="<?= $base ?>/blood/availability.php" class="btn btn-outline-red">View Full Availability →</a>
        </div>
    </div>
</section>

<!-- ===== EMERGENCY CTA ===== -->
<section class="emergency-cta">
    <div class="section-container">
        <div class="cta-card card">
            <div class="cta-icon">🚨</div>
            <h2>Need Blood Urgently?</h2>
            <p>Submit an emergency request now. Our system alerts nearby donors and hospitals immediately.</p>
            <a href="<?= $base ?>/emergency/request.php" class="btn btn-danger btn-lg">Submit Emergency Request</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    function updateStats() {
        fetch('api/live_data.php?action=all')
            .then(res => res.json())
            .then(data => {
                // Update stats
                if (data.stats) {
                    document.getElementById('statDonors').textContent = data.stats.donors;
                    document.getElementById('statHospitals').textContent = data.stats.hospitals;
                    document.getElementById('statFulfilled').textContent = data.stats.fulfilled;
                }
                
                // Update availability
                if (data.availability) {
                    for (const [group, info] of Object.entries(data.availability)) {
                        const id = 'avail-' + group.replace('+', 'plus').replace('-', 'minus');
                        const card = document.getElementById(id);
                        if (card) {
                            card.querySelector('.avail-mini-units').textContent = info.units;
                        }
                    }
                }

                // Update Activities (Ticker)
                if (data.activities && data.activities.length > 0) {
                    const ticker = document.getElementById('liveTicker');
                    let tickerHtml = '';
                    data.activities.forEach(act => {
                        tickerHtml += `<div class="ticker-item">${act.msg}</div>`;
                    });
                    ticker.innerHTML = tickerHtml;
                }

                document.getElementById('lastSync').textContent = new Date().toLocaleTimeString();
            })
            .catch(err => {
                console.error('Live update error:', err);
                document.getElementById('liveStatus').textContent = '❌ Disconnected';
            });
    }
    
    // Poll every 10 seconds for landing page
    setInterval(updateStats, 10000);
});
</script>
