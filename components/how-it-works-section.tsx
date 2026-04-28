import { Smartphone, Car, ShieldCheck } from 'lucide-react'

const steps = [
  {
    step: '01',
    icon: Smartphone,
    title: 'Resident Generates Code',
    description:
      'The resident opens GateKeeper on their phone and generates a secure, time-limited access code for their visitor.',
    accentColor: 'oklch(0.6 0.2 260)',
    accentBg: 'oklch(0.6 0.2 260 / 0.1)',
    accentBorder: 'oklch(0.6 0.2 260 / 0.4)',
  },
  {
    step: '02',
    icon: Car,
    title: 'Visitor Arrives at Gate',
    description:
      'The visitor presents their code (QR or numeric) to the security officer at the estate entrance.',
    accentColor: 'oklch(0.65 0.18 220)',
    accentBg: 'oklch(0.65 0.18 220 / 0.1)',
    accentBorder: 'oklch(0.65 0.18 220 / 0.4)',
  },
  {
    step: '03',
    icon: ShieldCheck,
    title: 'Security Verifies & Grants Access',
    description:
      'Security scans the code instantly. GateKeeper validates it in real-time and grants or denies access with a single tap.',
    accentColor: 'oklch(0.7 0.18 200)',
    accentBg: 'oklch(0.7 0.18 200 / 0.1)',
    accentBorder: 'oklch(0.7 0.18 200 / 0.4)',
  },
]

export function HowItWorksSection() {
  return (
    <section id="how-it-works" className="relative py-24 lg:py-32">
      <div className="max-w-7xl mx-auto px-6 lg:px-8">
        {/* Header */}
        <div className="text-center mb-16">
          <div className="inline-flex items-center gap-2 px-4 py-1.5 rounded-full border border-border bg-white/5 text-muted-foreground text-sm font-medium mb-5">
            How It Works
          </div>
          <h2
            className="text-3xl sm:text-4xl lg:text-5xl font-bold text-foreground text-balance mb-4"
            style={{ fontFamily: 'var(--font-space-grotesk)', letterSpacing: '-0.02em' }}
          >
            Simple as 1, 2, 3
          </h2>
          <p className="text-muted-foreground max-w-md mx-auto leading-relaxed text-pretty">
            From code generation to gate clearance — the entire access flow happens in seconds.
          </p>
        </div>

        {/* Steps */}
        <div className="relative">
          {/* Connecting line (desktop) */}
          <div
            className="hidden lg:block absolute top-[3.25rem] left-[calc(16.666%+2rem)] right-[calc(16.666%+2rem)] h-px"
            style={{ background: 'linear-gradient(90deg, oklch(0.6 0.2 260 / 0.5), oklch(0.65 0.18 220 / 0.5), oklch(0.7 0.18 200 / 0.5))' }}
            aria-hidden="true"
          />

          <div className="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {steps.map((step, index) => (
              <div key={step.step} className="relative flex flex-col items-center text-center lg:items-center">
                {/* Step icon */}
                <div className="relative mb-6">
                  <div
                    className="w-[6.5rem] h-[6.5rem] rounded-2xl flex items-center justify-center relative z-10"
                    style={{
                      background: step.accentBg,
                      border: `1px solid ${step.accentBorder}`,
                      backdropFilter: 'blur(8px)',
                      boxShadow: `0 0 30px ${step.accentColor}20`,
                    }}
                  >
                    <step.icon className="w-9 h-9" style={{ color: step.accentColor }} />
                  </div>
                  {/* Step number badge */}
                  <div
                    className="absolute -top-2 -right-2 w-7 h-7 rounded-full border text-xs font-bold flex items-center justify-center z-20"
                    style={{
                      background: 'oklch(0.09 0.015 260)',
                      borderColor: step.accentBorder,
                      color: step.accentColor,
                      fontFamily: 'var(--font-space-grotesk)',
                    }}
                  >
                    {index + 1}
                  </div>
                </div>

                <h3
                  className="text-lg font-semibold text-foreground mb-3"
                  style={{ fontFamily: 'var(--font-space-grotesk)' }}
                >
                  {step.title}
                </h3>
                <p className="text-sm text-muted-foreground leading-relaxed max-w-xs">
                  {step.description}
                </p>
              </div>
            ))}
          </div>
        </div>
      </div>
    </section>
  )
}
