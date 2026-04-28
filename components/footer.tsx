import { Shield } from 'lucide-react'

const links = {
  Product: ['Features', 'Pricing', 'Security', 'Changelog'],
  Company: ['About', 'Blog', 'Careers', 'Press'],
  Support: ['Documentation', 'Help Center', 'Contact', 'Status'],
  Legal: ['Privacy Policy', 'Terms of Service', 'Cookie Policy'],
}

export function Footer() {
  return (
    <footer className="border-t border-border bg-[oklch(0.09_0.015_260)]">
      <div className="max-w-7xl mx-auto px-6 lg:px-8 py-16">
        <div className="grid grid-cols-2 md:grid-cols-5 gap-8 mb-12">
          {/* Brand */}
          <div className="col-span-2 md:col-span-1">
            <a href="#" className="flex items-center gap-2.5 mb-4">
              <div className="w-8 h-8 rounded-lg bg-primary/20 border border-primary/40 flex items-center justify-center">
                <Shield className="w-4 h-4 text-primary" />
              </div>
              <span
                className="text-foreground font-semibold text-lg tracking-tight"
                style={{ fontFamily: 'var(--font-space-grotesk)' }}
              >
                Gate<span className="text-primary">Keeper</span>
              </span>
            </a>
            <p className="text-xs text-muted-foreground leading-relaxed max-w-[180px]">
              Smart estate security and access control for modern communities.
            </p>
          </div>

          {/* Link columns */}
          {Object.entries(links).map(([category, items]) => (
            <div key={category}>
              <h4 className="text-xs font-semibold text-foreground uppercase tracking-wider mb-4">
                {category}
              </h4>
              <ul className="flex flex-col gap-3">
                {items.map((item) => (
                  <li key={item}>
                    <a
                      href="#"
                      className="text-sm text-muted-foreground hover:text-foreground transition-colors"
                    >
                      {item}
                    </a>
                  </li>
                ))}
              </ul>
            </div>
          ))}
        </div>

        {/* Bottom bar */}
        <div className="flex flex-col sm:flex-row items-center justify-between gap-4 pt-8 border-t border-border">
          <p className="text-xs text-muted-foreground">
            &copy; {new Date().getFullYear()} GateKeeper. All rights reserved.
          </p>
          <p className="text-xs text-muted-foreground">
            Built for secure, seamless estate living.
          </p>
        </div>
      </div>
    </footer>
  )
}
