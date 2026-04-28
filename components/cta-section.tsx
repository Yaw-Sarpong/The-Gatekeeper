import { ArrowRight, Mail } from 'lucide-react'

export function CtaSection() {
  return (
    <section className="relative py-24 lg:py-32 overflow-hidden">
      {/* Glow backdrop */}
      <div
        className="absolute inset-0 pointer-events-none"
        aria-hidden="true"
      >
        <div
          className="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[400px] rounded-full opacity-15"
          style={{ background: 'radial-gradient(ellipse, oklch(0.55 0.22 260), transparent 65%)' }}
        />
      </div>

      <div className="relative max-w-4xl mx-auto px-6 lg:px-8 text-center">
        {/* Badge */}
        <div className="inline-flex items-center gap-2 px-4 py-1.5 rounded-full border border-primary/30 bg-primary/10 text-primary text-sm font-medium mb-8">
          <span className="w-1.5 h-1.5 rounded-full bg-primary animate-pulse" />
          Ready to get started?
        </div>

        {/* Headline */}
        <h2
          className="text-3xl sm:text-4xl lg:text-6xl font-bold text-foreground text-balance mb-6"
          style={{ fontFamily: 'var(--font-space-grotesk)', letterSpacing: '-0.02em' }}
        >
          Upgrade Your Estate Security Today
        </h2>

        <p className="text-base sm:text-lg text-muted-foreground max-w-2xl mx-auto leading-relaxed mb-10 text-pretty">
          Join hundreds of estates already running smarter, safer communities with GateKeeper. Setup takes minutes.
        </p>

        {/* CTAs */}
        <div className="flex flex-col sm:flex-row items-center justify-center gap-4">
          <a
            href="#"
            className="group flex items-center gap-2 bg-primary hover:bg-primary/90 text-primary-foreground font-semibold px-8 py-4 rounded-xl transition-all duration-200 shadow-[0_0_40px_oklch(0.6_0.2_260/0.4)] hover:shadow-[0_0_55px_oklch(0.6_0.2_260/0.6)] text-sm"
          >
            Get Started — It&apos;s Free
            <ArrowRight className="w-4 h-4 group-hover:translate-x-0.5 transition-transform" />
          </a>
          <a
            href="#"
            className="group flex items-center gap-2.5 border border-border hover:border-primary/50 text-foreground font-medium px-8 py-4 rounded-xl transition-all duration-200 bg-white/5 hover:bg-white/10 text-sm"
          >
            <Mail className="w-4 h-4 text-muted-foreground group-hover:text-primary transition-colors" />
            Contact Us
          </a>
        </div>

        {/* Social proof */}
        <p className="mt-8 text-xs text-muted-foreground">
          No credit card required &nbsp;·&nbsp; 14-day free trial &nbsp;·&nbsp; Cancel anytime
        </p>
      </div>
    </section>
  )
}
