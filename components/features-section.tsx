"use client"

import { Users, Cpu, Fingerprint, MessageSquare, Megaphone, Wrench } from 'lucide-react'

const features = [
  {
    icon: Users,
    title: 'Visitor Management',
    description: 'Generate secure, time-based visitor access codes with automatic expiry and real-time tracking.',
    color: 'oklch(0.6 0.2 260)',
    border: 'oklch(0.6 0.2 260 / 0.3)',
    bg: 'oklch(0.6 0.2 260 / 0.08)',
  },
  {
    icon: Cpu,
    title: 'Smart Gate Verification',
    description: 'Security personnel verify visitors and residents instantly with one-tap confirmation at the gate.',
    color: 'oklch(0.65 0.18 220)',
    border: 'oklch(0.65 0.18 220 / 0.3)',
    bg: 'oklch(0.65 0.18 220 / 0.08)',
  },
  {
    icon: Fingerprint,
    title: 'Resident Digital ID',
    description: 'QR-based or token-based identity system that uniquely identifies every resident without physical cards.',
    color: 'oklch(0.7 0.18 200)',
    border: 'oklch(0.7 0.18 200 / 0.3)',
    bg: 'oklch(0.7 0.18 200 / 0.08)',
  },
  {
    icon: MessageSquare,
    title: 'Complaint Management',
    description: 'Track, manage, and resolve resident issues efficiently with a structured ticketing workflow.',
    color: 'oklch(0.6 0.22 280)',
    border: 'oklch(0.6 0.22 280 / 0.3)',
    bg: 'oklch(0.6 0.22 280 / 0.08)',
  },
  {
    icon: Megaphone,
    title: 'Notice Board',
    description: 'Broadcast important updates, announcements, and alerts across the entire estate instantly.',
    color: 'oklch(0.62 0.2 300)',
    border: 'oklch(0.62 0.2 300 / 0.3)',
    bg: 'oklch(0.62 0.2 300 / 0.08)',
  },
  {
    icon: Wrench,
    title: 'Service Directory',
    description: 'Connect residents with trusted, estate-verified service providers for maintenance and more.',
    color: 'oklch(0.65 0.2 240)',
    border: 'oklch(0.65 0.2 240 / 0.3)',
    bg: 'oklch(0.65 0.2 240 / 0.08)',
  },
]

export function FeaturesSection() {
  return (
    <section id="features" className="relative py-24 lg:py-32">
      {/* Subtle divider glow */}
      <div
        className="absolute top-0 left-1/2 -translate-x-1/2 w-px h-20 opacity-40"
        style={{ background: 'linear-gradient(to bottom, transparent, oklch(0.6 0.2 260), transparent)' }}
        aria-hidden="true"
      />

      <div className="max-w-7xl mx-auto px-6 lg:px-8">
        {/* Header */}
        <div className="text-center mb-16">
          <div className="inline-flex items-center gap-2 px-4 py-1.5 rounded-full border border-border bg-white/5 text-muted-foreground text-sm font-medium mb-5">
            Core Features
          </div>
          <h2
            className="text-3xl sm:text-4xl lg:text-5xl font-bold text-foreground text-balance mb-4"
            style={{ fontFamily: 'var(--font-space-grotesk)', letterSpacing: '-0.02em' }}
          >
            Everything your estate needs
          </h2>
          <p className="text-muted-foreground max-w-xl mx-auto leading-relaxed text-pretty">
            A complete, integrated platform designed to give estate managers, residents, and security teams everything they need in one place.
          </p>
        </div>

        {/* Grid */}
        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
          {features.map((feature) => (
            <div
              key={feature.title}
              className="group relative p-6 rounded-2xl border transition-all duration-300 hover:scale-[1.02] cursor-default"
              style={{
                background: 'oklch(0.12 0.02 258 / 0.8)',
                borderColor: 'oklch(0.22 0.025 255)',
                backdropFilter: 'blur(12px)',
              }}
              onMouseEnter={(e) => {
                e.currentTarget.style.borderColor = feature.border
                e.currentTarget.style.boxShadow = `0 0 30px ${feature.color}22`
              }}
              onMouseLeave={(e) => {
                e.currentTarget.style.borderColor = 'oklch(0.22 0.025 255)'
                e.currentTarget.style.boxShadow = 'none'
              }}
            >
              <div
                className="w-11 h-11 rounded-xl flex items-center justify-center mb-4"
                style={{ background: feature.bg, border: `1px solid ${feature.border}` }}
              >
                <feature.icon className="w-5 h-5" style={{ color: feature.color }} />
              </div>
              <h3
                className="text-base font-semibold text-foreground mb-2"
                style={{ fontFamily: 'var(--font-space-grotesk)' }}
              >
                {feature.title}
              </h3>
              <p className="text-sm text-muted-foreground leading-relaxed">
                {feature.description}
              </p>
            </div>
          ))}
        </div>
      </div>
    </section>
  )
}
