'use client'

import { useState } from 'react'
import {
  LayoutDashboard, Users, BarChart3, Settings,
  Home, QrCode, Bell, MessageSquare,
  Scan, CheckCircle2, XCircle, Shield,
} from 'lucide-react'

const roles = [
  {
    id: 'admin',
    label: 'Admin Dashboard',
    tagline: 'Full control over users, services, and reports',
    icon: LayoutDashboard,
    accentColor: 'oklch(0.6 0.2 260)',
    accentBg: 'oklch(0.6 0.2 260 / 0.1)',
    accentBorder: 'oklch(0.6 0.2 260 / 0.35)',
    preview: [
      {
        icon: Users,
        label: 'Total Residents',
        value: '248',
        change: '+12 this month',
        changeColor: 'text-green-400',
      },
      {
        icon: BarChart3,
        label: 'Visitor Entries',
        value: '1,024',
        change: 'Last 30 days',
        changeColor: 'text-muted-foreground',
      },
      {
        icon: Settings,
        label: 'Pending Requests',
        value: '17',
        change: '3 urgent',
        changeColor: 'text-yellow-400',
      },
    ],
    actions: ['Manage Users', 'View Reports', 'Configure Gates', 'Broadcast Notice'],
  },
  {
    id: 'resident',
    label: 'Resident Portal',
    tagline: 'Request access, submit complaints, view notices',
    icon: Home,
    accentColor: 'oklch(0.65 0.18 220)',
    accentBg: 'oklch(0.65 0.18 220 / 0.1)',
    accentBorder: 'oklch(0.65 0.18 220 / 0.35)',
    preview: [
      {
        icon: QrCode,
        label: 'Your Visitor Code',
        value: 'GK-4291',
        change: 'Expires 5h 20m',
        changeColor: 'text-muted-foreground',
      },
      {
        icon: Bell,
        label: 'New Notices',
        value: '4',
        change: 'Unread',
        changeColor: 'text-primary',
      },
      {
        icon: MessageSquare,
        label: 'Open Complaints',
        value: '2',
        change: '1 in progress',
        changeColor: 'text-yellow-400',
      },
    ],
    actions: ['Generate Visitor Code', 'Submit Complaint', 'View Notices', 'Service Directory'],
  },
  {
    id: 'security',
    label: 'Security Interface',
    tagline: 'Fast verification system for gate control',
    icon: Shield,
    accentColor: 'oklch(0.7 0.18 200)',
    accentBg: 'oklch(0.7 0.18 200 / 0.1)',
    accentBorder: 'oklch(0.7 0.18 200 / 0.35)',
    preview: [
      {
        icon: Scan,
        label: 'Scan Result',
        value: 'VERIFIED',
        change: 'James Mensah — A-204',
        changeColor: 'text-green-400',
      },
      {
        icon: CheckCircle2,
        label: 'Granted Today',
        value: '34',
        change: 'Entries',
        changeColor: 'text-green-400',
      },
      {
        icon: XCircle,
        label: 'Denied Today',
        value: '3',
        change: 'Invalid codes',
        changeColor: 'text-red-400',
      },
    ],
    actions: ['Scan QR Code', 'Manual Entry', 'View Logs', 'Emergency Lock'],
  },
]

export function RolesSection() {
  const [active, setActive] = useState('admin')
  const role = roles.find((r) => r.id === active)!

  return (
    <section id="roles" className="relative py-24 lg:py-32">
      {/* background accent */}
      <div
        className="absolute inset-0 pointer-events-none opacity-5"
        style={{ background: `radial-gradient(ellipse 60% 50% at 50% 50%, ${role.accentColor}, transparent)` }}
        aria-hidden="true"
      />

      <div className="max-w-7xl mx-auto px-6 lg:px-8">
        {/* Header */}
        <div className="text-center mb-12">
          <div className="inline-flex items-center gap-2 px-4 py-1.5 rounded-full border border-border bg-white/5 text-muted-foreground text-sm font-medium mb-5">
            Role-Based Experience
          </div>
          <h2
            className="text-3xl sm:text-4xl lg:text-5xl font-bold text-foreground text-balance mb-4"
            style={{ fontFamily: 'var(--font-space-grotesk)', letterSpacing: '-0.02em' }}
          >
            Built for every stakeholder
          </h2>
          <p className="text-muted-foreground max-w-xl mx-auto leading-relaxed text-pretty">
            A tailored experience for each role — administrators, residents, and security personnel all get exactly what they need.
          </p>
        </div>

        {/* Tab selector */}
        <div className="flex justify-center mb-10">
          <div className="flex gap-1 p-1 rounded-xl bg-white/5 border border-border">
            {roles.map((r) => (
              <button
                key={r.id}
                onClick={() => setActive(r.id)}
                className="flex items-center gap-2 px-5 py-2.5 rounded-lg text-sm font-medium transition-all duration-200"
                style={{
                  background: active === r.id ? r.accentBg : 'transparent',
                  border: active === r.id ? `1px solid ${r.accentBorder}` : '1px solid transparent',
                  color: active === r.id ? r.accentColor : 'oklch(0.55 0.015 240)',
                }}
              >
                <r.icon className="w-4 h-4" />
                <span className="hidden sm:inline">{r.label}</span>
              </button>
            ))}
          </div>
        </div>

        {/* Panel */}
        <div
          key={role.id}
          className="relative rounded-2xl border overflow-hidden"
          style={{
            background: 'oklch(0.11 0.02 258 / 0.9)',
            borderColor: role.accentBorder,
            backdropFilter: 'blur(16px)',
            boxShadow: `0 0 60px ${role.accentColor}18`,
          }}
        >
          {/* Header bar */}
          <div
            className="flex items-center gap-4 px-6 py-4 border-b"
            style={{ borderColor: 'oklch(0.22 0.025 255)', background: 'oklch(0.12 0.022 258)' }}
          >
            <div
              className="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0"
              style={{ background: role.accentBg, border: `1px solid ${role.accentBorder}` }}
            >
              <role.icon className="w-5 h-5" style={{ color: role.accentColor }} />
            </div>
            <div>
              <div className="font-semibold text-foreground text-sm" style={{ fontFamily: 'var(--font-space-grotesk)' }}>
                {role.label}
              </div>
              <div className="text-xs text-muted-foreground">{role.tagline}</div>
            </div>
          </div>

          {/* Stats grid */}
          <div className="grid grid-cols-1 sm:grid-cols-3 gap-px bg-white/5 border-b border-white/5">
            {role.preview.map((stat) => (
              <div key={stat.label} className="bg-[oklch(0.12_0.02_258)] p-6 flex flex-col gap-2">
                <div className="flex items-center gap-2">
                  <stat.icon className="w-4 h-4 text-muted-foreground" />
                  <span className="text-xs text-muted-foreground uppercase tracking-wider">{stat.label}</span>
                </div>
                <div
                  className="text-2xl font-bold text-foreground"
                  style={{ fontFamily: 'var(--font-space-grotesk)' }}
                >
                  {stat.value}
                </div>
                <div className={`text-xs ${stat.changeColor}`}>{stat.change}</div>
              </div>
            ))}
          </div>

          {/* Quick actions */}
          <div className="p-6">
            <div className="text-xs font-medium text-muted-foreground uppercase tracking-wider mb-4">Quick Actions</div>
            <div className="flex flex-wrap gap-2">
              {role.actions.map((action) => (
                <button
                  key={action}
                  className="px-4 py-2 text-sm rounded-lg border transition-all duration-200 hover:scale-105"
                  style={{
                    background: role.accentBg,
                    borderColor: role.accentBorder,
                    color: role.accentColor,
                  }}
                >
                  {action}
                </button>
              ))}
            </div>
          </div>
        </div>
      </div>
    </section>
  )
}
