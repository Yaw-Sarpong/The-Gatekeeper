'use client'

import { ArrowRight, Play, QrCode, UserCheck, Bell, AlertCircle, Shield } from 'lucide-react'

export function HeroSection() {
  return (
    <section className="relative min-h-screen flex flex-col items-center justify-center overflow-hidden pt-16">
      {/* Background radial glows */}
      <div
        className="absolute inset-0 pointer-events-none"
        aria-hidden="true"
      >
        <div className="absolute top-[-10%] left-1/2 -translate-x-1/2 w-[900px] h-[600px] rounded-full opacity-20"
          style={{ background: 'radial-gradient(ellipse, oklch(0.55 0.22 260) 0%, transparent 70%)' }}
        />
        <div className="absolute bottom-0 left-[-10%] w-[500px] h-[500px] rounded-full opacity-10"
          style={{ background: 'radial-gradient(ellipse, oklch(0.65 0.18 220) 0%, transparent 70%)' }}
        />
        <div className="absolute bottom-0 right-[-10%] w-[500px] h-[500px] rounded-full opacity-10"
          style={{ background: 'radial-gradient(ellipse, oklch(0.5 0.22 280) 0%, transparent 70%)' }}
        />
        {/* Grid lines */}
        <div className="absolute inset-0 opacity-[0.04]"
          style={{
            backgroundImage: 'linear-gradient(oklch(0.96 0.005 220) 1px, transparent 1px), linear-gradient(90deg, oklch(0.96 0.005 220) 1px, transparent 1px)',
            backgroundSize: '80px 80px',
          }}
        />
      </div>

      <div className="relative z-10 max-w-7xl mx-auto px-6 lg:px-8 py-20 flex flex-col items-center text-center">
        {/* Badge */}
        <div className="inline-flex items-center gap-2 px-4 py-1.5 rounded-full border border-primary/30 bg-primary/10 text-primary text-sm font-medium mb-8">
          <span className="w-1.5 h-1.5 rounded-full bg-primary animate-pulse" />
          Next-Gen Estate Security Platform
        </div>

        {/* Headline */}
        <h1
          className="text-4xl sm:text-5xl md:text-6xl lg:text-7xl font-bold text-balance leading-tight text-foreground mb-6"
          style={{ fontFamily: 'var(--font-space-grotesk)', letterSpacing: '-0.02em' }}
        >
          Smart Estate Security.{' '}
          <span
            className="relative"
            style={{ WebkitTextFillColor: 'transparent', WebkitBackgroundClip: 'text', backgroundClip: 'text', backgroundImage: 'linear-gradient(135deg, oklch(0.7 0.2 240), oklch(0.6 0.22 270))' }}
          >
            Seamless Living.
          </span>
        </h1>

        {/* Subheadline */}
        <p className="text-base sm:text-lg text-muted-foreground max-w-2xl leading-relaxed mb-10 text-pretty">
          Control access, manage residents, and secure your estate — all from one intelligent platform.
        </p>

        {/* CTAs */}
        <div className="flex flex-col sm:flex-row items-center gap-4 mb-20">
          <a
            href="#"
            className="group flex items-center gap-2 bg-primary hover:bg-primary/90 text-primary-foreground font-semibold px-7 py-3.5 rounded-xl transition-all duration-200 shadow-[0_0_30px_oklch(0.6_0.2_260/0.4)] hover:shadow-[0_0_40px_oklch(0.6_0.2_260/0.6)] text-sm"
          >
            Get Started
            <ArrowRight className="w-4 h-4 group-hover:translate-x-0.5 transition-transform" />
          </a>
          <a
            href="#"
            className="group flex items-center gap-2.5 border border-border hover:border-primary/50 text-foreground font-medium px-7 py-3.5 rounded-xl transition-all duration-200 bg-white/5 hover:bg-white/10 text-sm backdrop-blur-sm"
          >
            <div className="w-6 h-6 rounded-full border border-primary/40 bg-primary/10 flex items-center justify-center">
              <Play className="w-3 h-3 text-primary fill-primary" />
            </div>
            Request Demo
          </a>
        </div>

        {/* Dashboard Mockup */}
        <div className="relative w-full max-w-5xl">
          {/* Outer glow ring */}
          <div className="absolute -inset-px rounded-2xl opacity-40"
            style={{ background: 'linear-gradient(135deg, oklch(0.6 0.2 260), oklch(0.5 0.22 280), oklch(0.65 0.18 220))', filter: 'blur(1px)' }}
            aria-hidden="true"
          />

          {/* Dashboard card */}
          <div className="relative rounded-2xl border border-white/10 overflow-hidden"
            style={{ background: 'oklch(0.11 0.02 258 / 0.9)', backdropFilter: 'blur(20px)' }}
          >
            {/* Titlebar */}
            <div className="flex items-center gap-2 px-5 py-3.5 border-b border-white/10">
              <div className="flex gap-1.5">
                <div className="w-3 h-3 rounded-full bg-red-500/60" />
                <div className="w-3 h-3 rounded-full bg-yellow-500/60" />
                <div className="w-3 h-3 rounded-full bg-green-500/60" />
              </div>
              <div className="flex-1 flex justify-center">
                <div className="flex items-center gap-2 bg-white/5 border border-white/10 rounded-md px-4 py-1 text-xs text-muted-foreground">
                  <Shield className="w-3 h-3 text-primary" />
                  app.gatekeeper.io/dashboard
                </div>
              </div>
            </div>

            {/* Dashboard content */}
            <div className="grid grid-cols-1 md:grid-cols-3 gap-px bg-white/5">
              {/* Visitor Code Panel */}
              <div className="bg-[oklch(0.12_0.02_258)] p-5 flex flex-col gap-4">
                <div className="flex items-center justify-between">
                  <span className="text-xs font-medium text-muted-foreground uppercase tracking-wider">Visitor Access</span>
                  <span className="w-2 h-2 rounded-full bg-green-400 animate-pulse" />
                </div>
                <div className="flex-1 flex flex-col items-center justify-center gap-3 py-4">
                  <div className="p-3 rounded-xl bg-primary/10 border border-primary/20">
                    <QrCode className="w-10 h-10 text-primary" />
                  </div>
                  <div className="text-center">
                    <div className="text-xl font-bold text-foreground tracking-[0.15em]" style={{ fontFamily: 'monospace' }}>
                      GK-7834
                    </div>
                    <div className="text-xs text-muted-foreground mt-1">Expires in 2h 45m</div>
                  </div>
                </div>
                <button className="w-full text-xs font-medium bg-primary/15 hover:bg-primary/25 border border-primary/25 text-primary rounded-lg py-2 transition-colors">
                  Generate New Code
                </button>
              </div>

              {/* Resident Verification */}
              <div className="bg-[oklch(0.12_0.02_258)] p-5 flex flex-col gap-4">
                <div className="flex items-center justify-between">
                  <span className="text-xs font-medium text-muted-foreground uppercase tracking-wider">Residents</span>
                  <span className="text-xs text-primary font-medium">12 Active</span>
                </div>
                <div className="flex flex-col gap-2">
                  {[
                    { name: 'James Mensah', unit: 'A-204', status: 'verified', color: 'bg-green-400' },
                    { name: 'Ama Osei', unit: 'B-107', status: 'verified', color: 'bg-green-400' },
                    { name: 'Kwame Asante', unit: 'C-312', status: 'pending', color: 'bg-yellow-400' },
                  ].map((r) => (
                    <div key={r.name} className="flex items-center gap-3 p-2.5 rounded-lg bg-white/5 border border-white/5">
                      <div className="w-8 h-8 rounded-full bg-primary/20 border border-primary/20 flex items-center justify-center flex-shrink-0">
                        <span className="text-xs font-bold text-primary">{r.name[0]}</span>
                      </div>
                      <div className="flex-1 min-w-0">
                        <div className="text-xs font-medium text-foreground truncate">{r.name}</div>
                        <div className="text-xs text-muted-foreground">Unit {r.unit}</div>
                      </div>
                      <div className={`w-2 h-2 rounded-full flex-shrink-0 ${r.color}`} />
                    </div>
                  ))}
                </div>
                <div className="flex items-center gap-2 text-xs text-muted-foreground">
                  <UserCheck className="w-3 h-3 text-green-400" />
                  ID & QR Verified
                </div>
              </div>

              {/* Gate + Complaints */}
              <div className="bg-[oklch(0.12_0.02_258)] p-5 flex flex-col gap-4">
                {/* Gate Status */}
                <div className="rounded-xl bg-white/5 border border-white/10 p-4">
                  <div className="flex items-center justify-between mb-3">
                    <span className="text-xs font-medium text-muted-foreground uppercase tracking-wider">Main Gate</span>
                    <span className="flex items-center gap-1 text-xs text-green-400 font-medium">
                      <span className="w-1.5 h-1.5 rounded-full bg-green-400 animate-pulse" />
                      Online
                    </span>
                  </div>
                  <div className="flex gap-2">
                    <button className="flex-1 text-xs py-2 rounded-lg bg-primary/15 border border-primary/25 text-primary font-medium hover:bg-primary/25 transition-colors">
                      Open
                    </button>
                    <button className="flex-1 text-xs py-2 rounded-lg bg-red-500/10 border border-red-500/25 text-red-400 font-medium hover:bg-red-500/20 transition-colors">
                      Lock
                    </button>
                  </div>
                </div>

                {/* Complaints */}
                <div>
                  <div className="flex items-center justify-between mb-2">
                    <span className="text-xs font-medium text-muted-foreground uppercase tracking-wider">Complaints</span>
                    <span className="text-xs bg-yellow-500/10 text-yellow-400 border border-yellow-500/20 rounded-full px-2 py-0.5">3 open</span>
                  </div>
                  <div className="flex flex-col gap-1.5">
                    {[
                      { text: 'Street light out on Block B', icon: AlertCircle, color: 'text-yellow-400' },
                      { text: 'Noise complaint from A-101', icon: Bell, color: 'text-orange-400' },
                    ].map((c, i) => (
                      <div key={i} className="flex items-start gap-2 p-2 rounded-lg bg-white/5 border border-white/5">
                        <c.icon className={`w-3 h-3 mt-0.5 flex-shrink-0 ${c.color}`} />
                        <span className="text-xs text-muted-foreground leading-relaxed">{c.text}</span>
                      </div>
                    ))}
                  </div>
                </div>
              </div>
            </div>

            {/* Bottom stats bar */}
            <div className="flex items-center justify-between px-6 py-3 border-t border-white/10 bg-white/[0.02]">
              {[
                { label: 'Residents', value: '248' },
                { label: 'Visitors Today', value: '34' },
                { label: 'Open Complaints', value: '7' },
                { label: 'Uptime', value: '99.9%' },
              ].map((s) => (
                <div key={s.label} className="text-center hidden sm:block">
                  <div className="text-sm font-bold text-foreground" style={{ fontFamily: 'var(--font-space-grotesk)' }}>{s.value}</div>
                  <div className="text-xs text-muted-foreground">{s.label}</div>
                </div>
              ))}
            </div>
          </div>
        </div>
      </div>
    </section>
  )
}
