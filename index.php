<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>GateKeeper — Smart Estate Security &amp; Access Control</title>
  <meta name="description" content="Control access, manage residents, and secure your estate — all from one intelligent platform. Visitor management, smart gate verification, and more.">
  
  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
  
  <!-- Styles -->
  <link rel="stylesheet" href="main%20landing/public_html/css/styles.css">
</head>
<body>

<!-- Navbar -->
<header class="navbar">
  <nav class="container navbar-inner">
    <!-- Logo -->
    <a href="#" class="navbar-logo">
      <div class="navbar-logo-icon">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/>
        </svg>
      </div>
      <span class="navbar-logo-text">Gate<span>Keeper</span></span>
    </a>

    <!-- Desktop Links -->
    <div class="navbar-links">
      <a href="#features">Features</a>
      <a href="#roles">Roles</a>
      <a href="#security">Security</a>
      <a href="#how-it-works">How It Works</a>
    </div>

    <!-- CTAs -->
    <div class="navbar-ctas">
      <a href="login.php" class="btn-text">Sign In</a>
      <a href="login.php" class="btn-primary">Get Started</a>
    </div>

    <!-- Mobile Toggle -->
    <button class="navbar-mobile-toggle" aria-label="Toggle menu">
      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <line x1="4" x2="20" y1="12" y2="12"></line>
        <line x1="4" x2="20" y1="6" y2="6"></line>
        <line x1="4" x2="20" y1="18" y2="18"></line>
      </svg>
    </button>
  </nav>

  <!-- Mobile Menu -->
  <div class="navbar-mobile-menu">
    <a href="#features">Features</a>
    <a href="#roles">Roles</a>
    <a href="#security">Security</a>
    <a href="#how-it-works">How It Works</a>
    <a href="login.php" class="btn-primary">Get Started</a>
  </div>
</header>

<!-- Hero Section -->
<section class="hero">
  <!-- Background Effects -->
  <div class="hero-bg" aria-hidden="true">
    <div class="hero-glow-1"></div>
    <div class="hero-glow-2"></div>
    <div class="hero-glow-3"></div>
    <div class="hero-grid"></div>
  </div>

  <div class="hero-content">
    <!-- Badge -->
    <div class="hero-badge">
      <span class="hero-badge-dot"></span>
      Next-Gen Estate Security Platform
    </div>

    <!-- Headline -->
    <h1 class="hero-title text-balance">
      Smart Estate Security. <span class="hero-title-gradient">Seamless Living.</span>
    </h1>

    <!-- Subheadline -->
    <p class="hero-subtitle text-pretty">
      Control access, manage residents, and secure your estate — all from one intelligent platform.
    </p>

    <!-- CTAs -->
    <div class="hero-ctas">
      <a href="login.php" class="btn btn-primary">
        Get Started
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>
        </svg>
      </a>
      <a href="#" class="btn btn-secondary">
        <div class="btn-icon">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <polygon points="6 3 20 12 6 21 6 3"/>
          </svg>
        </div>
        Request Demo
      </a>
    </div>

    <!-- Dashboard Mockup -->
    <div class="hero-dashboard">
      <div class="hero-dashboard-glow" aria-hidden="true"></div>
      <div class="hero-dashboard-card">
        <!-- Titlebar -->
        <div class="dashboard-titlebar">
          <div class="dashboard-dots">
            <span></span><span></span><span></span>
          </div>
          <div class="dashboard-url">
            <div class="dashboard-url-inner">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/>
              </svg>
              app.gatekeeper.io/dashboard
            </div>
          </div>
        </div>

        <!-- Dashboard Content -->
        <div class="dashboard-content">
          <!-- Visitor Code Panel -->
          <div class="dashboard-panel">
            <div class="panel-header">
              <span class="panel-label">Visitor Access</span>
              <span class="status-dot green"></span>
            </div>
            <div class="panel-qr">
              <div class="qr-icon-wrapper">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <rect width="5" height="5" x="3" y="3" rx="1"/><rect width="5" height="5" x="16" y="3" rx="1"/><rect width="5" height="5" x="3" y="16" rx="1"/><path d="M21 16h-3a2 2 0 0 0-2 2v3"/><path d="M21 21v.01"/><path d="M12 7v3a2 2 0 0 1-2 2H7"/><path d="M3 12h.01"/><path d="M12 3h.01"/><path d="M12 16v.01"/><path d="M16 12h1"/><path d="M21 12v.01"/><path d="M12 21v-1"/>
                </svg>
              </div>
              <div>
                <div class="qr-code">GK-7834</div>
                <div class="qr-expires">Expires in 2h 45m</div>
              </div>
            </div>
            <button class="panel-btn">Generate New Code</button>
          </div>

          <!-- Residents Panel -->
          <div class="dashboard-panel">
            <div class="panel-header">
              <span class="panel-label">Residents</span>
              <span style="font-size: 0.75rem; color: var(--primary); font-weight: 500;">12 Active</span>
            </div>
            <div class="resident-list">
              <div class="resident-item">
                <div class="resident-avatar">J</div>
                <div class="resident-info">
                  <div class="resident-name">James Mensah</div>
                  <div class="resident-unit">Unit A-204</div>
                </div>
                <span class="status-dot green"></span>
              </div>
              <div class="resident-item">
                <div class="resident-avatar">A</div>
                <div class="resident-info">
                  <div class="resident-name">Ama Osei</div>
                  <div class="resident-unit">Unit B-107</div>
                </div>
                <span class="status-dot green"></span>
              </div>
              <div class="resident-item">
                <div class="resident-avatar">K</div>
                <div class="resident-info">
                  <div class="resident-name">Kwame Asante</div>
                  <div class="resident-unit">Unit C-312</div>
                </div>
                <span class="status-dot yellow"></span>
              </div>
            </div>
            <div class="panel-footer">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><polyline points="16 11 18 13 22 9"/>
              </svg>
              ID &amp; QR Verified
            </div>
          </div>

          <!-- Gate + Complaints Panel -->
          <div class="dashboard-panel">
            <div class="gate-card">
              <div class="gate-header">
                <span class="panel-label">Main Gate</span>
                <span class="gate-status">
                  <span></span> Online
                </span>
              </div>
              <div class="gate-buttons">
                <button class="gate-btn open">Open</button>
                <button class="gate-btn lock">Lock</button>
              </div>
            </div>
            <div style="margin-top: 1rem;">
              <div class="complaints-header">
                <span class="panel-label">Complaints</span>
                <span class="complaints-badge">3 open</span>
              </div>
              <div class="complaint-list">
                <div class="complaint-item">
                  <svg class="yellow" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/>
                  </svg>
                  <span>Street light out on Block B</span>
                </div>
                <div class="complaint-item">
                  <svg class="orange" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/>
                  </svg>
                  <span>Noise complaint from A-101</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Stats Bar -->
        <div class="dashboard-stats">
          <div class="stat-item">
            <div class="stat-value">248</div>
            <div class="stat-label">Residents</div>
          </div>
          <div class="stat-item">
            <div class="stat-value">34</div>
            <div class="stat-label">Visitors Today</div>
          </div>
          <div class="stat-item">
            <div class="stat-value">7</div>
            <div class="stat-label">Open Complaints</div>
          </div>
          <div class="stat-item">
            <div class="stat-value">99.9%</div>
            <div class="stat-label">Uptime</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Features Section -->
<section id="features" class="features">
  <div class="features-divider" aria-hidden="true"></div>
  <div class="container">
    <div class="section-header">
      <div class="section-badge">Core Features</div>
      <h2 class="section-title text-balance">Everything your estate needs</h2>
      <p class="section-subtitle text-pretty">
        A complete, integrated platform designed to give estate managers, residents, and security teams everything they need in one place.
      </p>
    </div>

    <div class="features-grid">
      <!-- Feature 1 -->
      <div class="feature-card" data-accent="purple">
        <div class="feature-icon">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
          </svg>
        </div>
        <h3 class="feature-title">Visitor Management</h3>
        <p class="feature-description">Generate secure, time-based visitor access codes with automatic expiry and real-time tracking.</p>
      </div>

      <!-- Feature 2 -->
      <div class="feature-card" data-accent="cyan">
        <div class="feature-icon">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect width="16" height="16" x="4" y="4" rx="2"/><rect width="6" height="6" x="9" y="9" rx="1"/><path d="M15 2v2"/><path d="M15 20v2"/><path d="M2 15h2"/><path d="M2 9h2"/><path d="M20 15h2"/><path d="M20 9h2"/><path d="M9 2v2"/><path d="M9 20v2"/>
          </svg>
        </div>
        <h3 class="feature-title">Smart Gate Verification</h3>
        <p class="feature-description">Security personnel verify visitors and residents instantly with one-tap confirmation at the gate.</p>
      </div>

      <!-- Feature 3 -->
      <div class="feature-card" data-accent="teal">
        <div class="feature-icon">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 10a2 2 0 0 0-2 2c0 1.02-.1 2.51-.26 4"/><path d="M14 13.12c0 2.38 0 6.38-1 8.88"/><path d="M17.29 21.02c.12-.6.43-2.3.5-3.02"/><path d="M2 12a10 10 0 0 1 18-6"/><path d="M2 16h.01"/><path d="M21.8 16c.2-2 .131-5.354 0-6"/><path d="M5 19.5C5.5 18 6 15 6 12a6 6 0 0 1 .34-2"/><path d="M8.65 22c.21-.66.45-1.32.57-2"/><path d="M9 6.8a6 6 0 0 1 9 5.2v2"/>
          </svg>
        </div>
        <h3 class="feature-title">Resident Digital ID</h3>
        <p class="feature-description">QR-based or token-based identity system that uniquely identifies every resident without physical cards.</p>
      </div>

      <!-- Feature 4 -->
      <div class="feature-card" data-accent="violet">
        <div class="feature-icon">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/>
          </svg>
        </div>
        <h3 class="feature-title">Complaint Management</h3>
        <p class="feature-description">Track, manage, and resolve resident issues efficiently with a structured ticketing workflow.</p>
      </div>

      <!-- Feature 5 -->
      <div class="feature-card" data-accent="magenta">
        <div class="feature-icon">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="m3 11 18-5v12L3 14v-3z"/><path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/>
          </svg>
        </div>
        <h3 class="feature-title">Notice Board</h3>
        <p class="feature-description">Broadcast important updates, announcements, and alerts across the entire estate instantly.</p>
      </div>

      <!-- Feature 6 -->
      <div class="feature-card" data-accent="indigo">
        <div class="feature-icon">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M3 21h18"/><path d="M19 21v-4"/><path d="M19 17a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2"/><path d="M5 21v-4"/><path d="m12 3 8 6v12H4V9l8-6z"/>
          </svg>
        </div>
        <h3 class="feature-title">Service Directory</h3>
        <p class="feature-description">Connect residents with trusted, estate-verified service providers for maintenance and more.</p>
      </div>
    </div>
  </div>
</section>

<!-- Roles Section -->
<section id="roles" class="roles">
  <div class="roles-bg" aria-hidden="true"></div>
  <div class="container">
    <div class="section-header">
      <div class="section-badge">Role-Based Experience</div>
      <h2 class="section-title text-balance">Built for every stakeholder</h2>
      <p class="section-subtitle text-pretty">
        A tailored experience for each role — administrators, residents, and security personnel all get exactly what they need.
      </p>
    </div>

    <!-- Tabs -->
    <div class="tabs-container">
      <div class="tabs-wrapper">
        <button class="tab-btn active" data-role="admin">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/>
          </svg>
          <span>Admin Dashboard</span>
        </button>
        <button class="tab-btn" data-role="resident">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>
          </svg>
          <span>Resident Portal</span>
        </button>
        <button class="tab-btn" data-role="security">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/>
          </svg>
          <span>Security Interface</span>
        </button>
      </div>
    </div>

    <!-- Admin Panel -->
    <div class="role-panel active" data-role="admin">
      <div class="role-header">
        <div class="role-icon">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/>
          </svg>
        </div>
        <div class="role-info">
          <h3>Admin Dashboard</h3>
          <p>Full control over users, services, and reports</p>
        </div>
      </div>
      <div class="role-stats">
        <div class="role-stat">
          <div class="role-stat-header">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
            </svg>
            <span>Total Residents</span>
          </div>
          <div class="role-stat-value">248</div>
          <div class="role-stat-change green">+12 this month</div>
        </div>
        <div class="role-stat">
          <div class="role-stat-header">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <line x1="12" x2="12" y1="20" y2="10"/><line x1="18" x2="18" y1="20" y2="4"/><line x1="6" x2="6" y1="20" y2="16"/>
            </svg>
            <span>Visitor Entries</span>
          </div>
          <div class="role-stat-value">1,024</div>
          <div class="role-stat-change muted">Last 30 days</div>
        </div>
        <div class="role-stat">
          <div class="role-stat-header">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"/><circle cx="12" cy="12" r="3"/>
            </svg>
            <span>Pending Requests</span>
          </div>
          <div class="role-stat-value">17</div>
          <div class="role-stat-change yellow">3 urgent</div>
        </div>
      </div>
      <div class="role-actions">
        <div class="role-actions-label">Quick Actions</div>
        <div class="role-actions-btns">
          <button class="role-action-btn">Manage Users</button>
          <button class="role-action-btn">View Reports</button>
          <button class="role-action-btn">Configure Gates</button>
          <button class="role-action-btn">Broadcast Notice</button>
        </div>
      </div>
    </div>

    <!-- Resident Panel -->
    <div class="role-panel" data-role="resident">
      <div class="role-header">
        <div class="role-icon">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>
          </svg>
        </div>
        <div class="role-info">
          <h3>Resident Portal</h3>
          <p>Request access, submit complaints, view notices</p>
        </div>
      </div>
      <div class="role-stats">
        <div class="role-stat">
          <div class="role-stat-header">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <rect width="5" height="5" x="3" y="3" rx="1"/><rect width="5" height="5" x="16" y="3" rx="1"/><rect width="5" height="5" x="3" y="16" rx="1"/><path d="M21 16h-3a2 2 0 0 0-2 2v3"/><path d="M21 21v.01"/><path d="M12 7v3a2 2 0 0 1-2 2H7"/><path d="M3 12h.01"/><path d="M12 3h.01"/><path d="M12 16v.01"/><path d="M16 12h1"/><path d="M21 12v.01"/><path d="M12 21v-1"/>
            </svg>
            <span>Your Visitor Code</span>
          </div>
          <div class="role-stat-value">GK-4291</div>
          <div class="role-stat-change muted">Expires 5h 20m</div>
        </div>
        <div class="role-stat">
          <div class="role-stat-header">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/>
            </svg>
            <span>New Notices</span>
          </div>
          <div class="role-stat-value">4</div>
          <div class="role-stat-change primary">Unread</div>
        </div>
        <div class="role-stat">
          <div class="role-stat-header">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/>
            </svg>
            <span>Open Complaints</span>
          </div>
          <div class="role-stat-value">2</div>
          <div class="role-stat-change yellow">1 in progress</div>
        </div>
      </div>
      <div class="role-actions">
        <div class="role-actions-label">Quick Actions</div>
        <div class="role-actions-btns">
          <button class="role-action-btn">Generate Visitor Code</button>
          <button class="role-action-btn">Submit Complaint</button>
          <button class="role-action-btn">View Notices</button>
          <button class="role-action-btn">Service Directory</button>
        </div>
      </div>
    </div>

    <!-- Security Panel -->
    <div class="role-panel" data-role="security">
      <div class="role-header">
        <div class="role-icon">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/>
          </svg>
        </div>
        <div class="role-info">
          <h3>Security Interface</h3>
          <p>Fast verification system for gate control</p>
        </div>
      </div>
      <div class="role-stats">
        <div class="role-stat">
          <div class="role-stat-header">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M3 7V5a2 2 0 0 1 2-2h2"/><path d="M17 3h2a2 2 0 0 1 2 2v2"/><path d="M21 17v2a2 2 0 0 1-2 2h-2"/><path d="M7 21H5a2 2 0 0 1-2-2v-2"/><path d="M8 14s1.5 2 4 2 4-2 4-2"/><path d="M9 9h.01"/><path d="M15 9h.01"/>
            </svg>
            <span>Scan Result</span>
          </div>
          <div class="role-stat-value">VERIFIED</div>
          <div class="role-stat-change green">James Mensah — A-204</div>
        </div>
        <div class="role-stat">
          <div class="role-stat-header">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="m9 11 3 3L22 4"/>
            </svg>
            <span>Granted Today</span>
          </div>
          <div class="role-stat-value">34</div>
          <div class="role-stat-change green">Entries</div>
        </div>
        <div class="role-stat">
          <div class="role-stat-header">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="12" cy="12" r="10"/><path d="m15 9-6 6"/><path d="m9 9 6 6"/>
            </svg>
            <span>Denied Today</span>
          </div>
          <div class="role-stat-value">3</div>
          <div class="role-stat-change red">Invalid codes</div>
        </div>
      </div>
      <div class="role-actions">
        <div class="role-actions-label">Quick Actions</div>
        <div class="role-actions-btns">
          <button class="role-action-btn">Scan QR Code</button>
          <button class="role-action-btn">Manual Entry</button>
          <button class="role-action-btn">View Logs</button>
          <button class="role-action-btn">Emergency Lock</button>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Security Section -->
<section id="security" class="security">
  <div class="security-bg" aria-hidden="true"></div>
  <div class="container">
    <div class="security-content">
      <!-- Left Copy -->
      <div class="security-copy">
        <div class="section-badge">Security &amp; Trust</div>
        <h2 class="text-balance">Enterprise-grade security, simplified.</h2>
        <p class="text-pretty">
          GateKeeper is built on a foundation of robust security principles. Every layer of the platform is designed to protect your estate, your residents, and their data.
        </p>
        <div class="trust-badges">
          <div class="trust-badge"><span></span> 256-bit Encryption</div>
          <div class="trust-badge"><span></span> ISO 27001 Aligned</div>
          <div class="trust-badge"><span></span> 99.9% Uptime SLA</div>
          <div class="trust-badge"><span></span> GDPR Compliant</div>
        </div>
      </div>

      <!-- Right Grid -->
      <div class="security-grid">
        <div class="security-card" data-accent="purple">
          <div class="security-card-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/>
            </svg>
          </div>
          <h3>Role-Based Access Control</h3>
          <p>Every user sees only what they need. Granular permissions ensure no unauthorized access.</p>
        </div>

        <div class="security-card" data-accent="cyan">
          <div class="security-card-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
            </svg>
          </div>
          <h3>Secure Authentication</h3>
          <p>Multi-factor authentication and encrypted sessions protect every login.</p>
        </div>

        <div class="security-card" data-accent="teal">
          <div class="security-card-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M3 5V19A9 3 0 0 0 21 19V5"/><path d="M3 12A9 3 0 0 0 21 12"/>
            </svg>
          </div>
          <h3>Data Protection</h3>
          <p>End-to-end encryption and secure cloud infrastructure keep your estate data private.</p>
        </div>

        <div class="security-card" data-accent="violet">
          <div class="security-card-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="m9 11 3 3L22 4"/>
            </svg>
          </div>
          <h3>Reliable Verification</h3>
          <p>QR codes, access tokens, and real-time validation ensure only authorized individuals enter.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- How It Works Section -->
<section id="how-it-works" class="how-it-works">
  <div class="container">
    <div class="section-header">
      <div class="section-badge">How It Works</div>
      <h2 class="section-title text-balance">Simple as 1, 2, 3</h2>
      <p class="section-subtitle text-pretty">
        From code generation to gate clearance — the entire access flow happens in seconds.
      </p>
    </div>

    <div class="steps-container">
      <div class="steps-line" aria-hidden="true"></div>
      <div class="steps-grid">
        <!-- Step 1 -->
        <div class="step" data-step="1">
          <div class="step-icon-wrapper">
            <div class="step-icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect width="14" height="20" x="5" y="2" rx="2" ry="2"/><path d="M12 18h.01"/>
              </svg>
            </div>
            <div class="step-number">1</div>
          </div>
          <h3>Resident Generates Code</h3>
          <p>The resident opens GateKeeper on their phone and generates a secure, time-limited access code for their visitor.</p>
        </div>

        <!-- Step 2 -->
        <div class="step" data-step="2">
          <div class="step-icon-wrapper">
            <div class="step-icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M19 17h2c.6 0 1-.4 1-1v-3c0-.9-.7-1.7-1.5-1.9C18.7 10.6 16 10 16 10s-1.3-1.4-2.2-2.3c-.5-.4-1.1-.7-1.8-.7H5c-.6 0-1.1.4-1.4.9l-1.4 2.9A3.7 3.7 0 0 0 2 12v4c0 .6.4 1 1 1h2"/><circle cx="7" cy="17" r="2"/><path d="M9 17h6"/><circle cx="17" cy="17" r="2"/>
              </svg>
            </div>
            <div class="step-number">2</div>
          </div>
          <h3>Visitor Arrives at Gate</h3>
          <p>The visitor presents their code (QR or numeric) to the security officer at the estate entrance.</p>
        </div>

        <!-- Step 3 -->
        <div class="step" data-step="3">
          <div class="step-icon-wrapper">
            <div class="step-icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10"/><path d="m9 12 2 2 4-4"/>
              </svg>
            </div>
            <div class="step-number">3</div>
          </div>
          <h3>Security Verifies &amp; Grants Access</h3>
          <p>Security scans the code instantly. GateKeeper validates it in real-time and grants or denies access with a single tap.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CTA Section -->
<section class="cta">
  <div class="cta-bg" aria-hidden="true"></div>
  <div class="container">
    <div class="cta-content">
      <div class="hero-badge">
        <span class="hero-badge-dot"></span>
        Ready to get started?
      </div>
      <h2 class="text-balance">Upgrade Your Estate Security Today</h2>
      <p class="text-pretty">
        Join hundreds of estates already running smarter, safer communities with GateKeeper. Setup takes minutes.
      </p>
      <div class="cta-buttons">
        <a href="login.php" class="btn btn-primary">
          Get Started — It's Free
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>
          </svg>
        </a>
        <a href="mailto:nanayawsarpz2@gmail.com" class="btn btn-secondary">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
          </svg>
          Contact Us
        </a>
      </div>
      <p class="cta-note">No credit card required &nbsp;·&nbsp; 14-day free trial &nbsp;·&nbsp; Cancel anytime</p>
    </div>
  </div>
</section>

<!-- Footer -->
<footer class="footer">
  <div class="container footer-content">
    <div class="footer-grid">
      <!-- Brand -->
      <div class="footer-brand">
        <a href="#">
          <div class="footer-brand-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/>
            </svg>
          </div>
          <span class="footer-brand-text">Gate<span>Keeper</span></span>
        </a>
        <p>Smart estate security and access control for modern communities.</p>
      </div>

      <!-- Product Links -->
      <div class="footer-links">
        <h4>Product</h4>
        <ul>
          <li><a href="#">Features</a></li>
          <li><a href="#">Pricing</a></li>
          <li><a href="#">Security</a></li>
          <li><a href="#">Changelog</a></li>
        </ul>
      </div>

      <!-- Company Links -->
      <div class="footer-links">
        <h4>Company</h4>
        <ul>
          <li><a href="#">About</a></li>
          <li><a href="#">Blog</a></li>
          <li><a href="#">Careers</a></li>
          <li><a href="#">Press</a></li>
        </ul>
      </div>

      <!-- Support Links -->
      <div class="footer-links">
        <h4>Support</h4>
        <ul>
          <li><a href="#">Documentation</a></li>
          <li><a href="#">Help Center</a></li>
          <li><a href="#">Contact</a></li>
          <li><a href="#">Status</a></li>
        </ul>
      </div>

      <!-- Legal Links -->
      <div class="footer-links">
        <h4>Legal</h4>
        <ul>
          <li><a href="#">Privacy Policy</a></li>
          <li><a href="#">Terms of Service</a></li>
          <li><a href="#">Cookie Policy</a></li>
        </ul>
      </div>
    </div>

    <!-- Bottom Bar -->
    <div class="footer-bottom">
      <p>&copy; <span class="current-year">2026</span> GateKeeper. All rights reserved.</p>
      <p>Built for secure, seamless estate living.</p>
    </div>
  </div>
</footer>

<!-- Scripts -->
<script src="main%20landing/public_html/js/main.js"></script>
</body>
</html>
