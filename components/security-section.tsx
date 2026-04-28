import { Shield, Lock, Database, CheckCircle } from 'lucide-react'

const pillars = [
  {
    icon: Shield,
    title: 'Role-Based Access Control',
    description:
      'Every user sees only what they need. Granular permissions ensure no unauthorized access.',
    accentColor: 'oklch(0.6 0.2 260)',
    accentBg: 'oklch(0.6 0.2 260 / 0.08)',
    accentBorder: 'oklch(0.6 0.2 260 / 0.3)',
  },
  {
    icon: Lock,
    title: 'Secure Authentication',
    description:
      'Multi-factor authentication and encrypted sessions protect every login.',
    accentColor: 'oklch(0.65 0.18 220)',
    accentBg: 'oklch(0.65 0.18 220 / 0.08)',
    accentBorder: 'oklch(0.65 0.18 220 / 0.3)',
  },
  {
    icon: Database,
    title: 'Data Protection',
    description:
      'End-to-end encryption and secure cloud infrastructure keep your estate data private.',
    accentColor: 'oklch(0.7 0.18 200)',
    accentBg: 'oklch(0.7 0.18 200 / 0.08)',
    accentBorder: 'oklch(0.7 0.18 200 / 0.3)',
  },
  {
    icon: CheckCircle,
    title: 'Reliable Verification',
    description:
      'QR codes, access tokens, and real-time validation ensure only authorized individuals enter.',
    accentColor: 'oklch(0.62 0.2 280)',
    accentBg: 'oklch(0.62 0.2 280 / 0.08)',
    accentBorder: 'oklch(0.62 0.2 280 / 0.3)',
  },
]

export function SecuritySection() {
  return (
    <section id="security" className="relative py-24 lg:py-32 overflow-hidden">
      {/* Background shield glow */}
      <div
        className="absolute inset-0 pointer-events-none"
        aria-hidden="true"
      >
        <div
          className="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[700px] h-[700px] rounded-full opacity-[0.06]"
          style={{ background: 'radial-gradient(circle, oklch(0.6 0.2 260), transparent 60%)' }}
        />
      </div>

      <div className="relative max-w-7xl mx-auto px-6 lg:px-8">
        <div className="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-20 items-center">
          {/* Left copy */}
          <div>
            <div className="inline-flex items-center gap-2 px-4 py-1.5 rounded-full border border-border bg-white/5 text-muted-foreground text-sm font-medium mb-6">
              Security & Trust
            </div>
            <h2
              className="text-3xl sm:text-4xl lg:text-5xl font-bold text-foreground text-balance mb-5"
              style={{ fontFamily: 'var(--font-space-grotesk)', letterSpacing: '-0.02em' }}
            >
              Enterprise-grade security, simplified.
            </h2>
            <p className="text-muted-foreground leading-relaxed mb-8 text-pretty">
              GateKeeper is built on a foundation of robust security principles. Every layer of the platform is designed to protect your estate, your residents, and their data.
            </p>

            {/* Trust badges */}
            <div className="flex flex-wrap gap-3">
              {['256-bit Encryption', 'ISO 27001 Aligned', '99.9% Uptime SLA', 'GDPR Compliant'].map((badge) => (
                <span
                  key={badge}
                  className="flex items-center gap-1.5 px-3 py-1.5 rounded-full border text-xs font-medium"
                  style={{
                    borderColor: 'oklch(0.6 0.2 260 / 0.35)',
                    background: 'oklch(0.6 0.2 260 / 0.06)',
                    color: 'oklch(0.75 0.15 240)',
                  }}
                >
                  <span className="w-1.5 h-1.5 rounded-full bg-[oklch(0.6_0.2_260)]" />
                  {badge}
                </span>
              ))}
            </div>
          </div>

          {/* Right grid */}
          <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
            {pillars.map((pillar) => (
              <div
                key={pillar.title}
                className="p-5 rounded-2xl border transition-all duration-300 hover:scale-[1.02]"
                style={{
                  background: 'oklch(0.12 0.02 258 / 0.8)',
                  borderColor: 'oklch(0.22 0.025 255)',
                  backdropFilter: 'blur(12px)',
                }}
              >
                <div
                  className="w-10 h-10 rounded-xl flex items-center justify-center mb-3"
                  style={{ background: pillar.accentBg, border: `1px solid ${pillar.accentBorder}` }}
                >
                  <pillar.icon className="w-5 h-5" style={{ color: pillar.accentColor }} />
                </div>
                <h3
                  className="text-sm font-semibold text-foreground mb-1.5"
                  style={{ fontFamily: 'var(--font-space-grotesk)' }}
                >
                  {pillar.title}
                </h3>
                <p className="text-xs text-muted-foreground leading-relaxed">
                  {pillar.description}
                </p>
              </div>
            ))}
          </div>
        </div>
      </div>
    </section>
  )
}
