import { Navbar } from '@/components/navbar'
import { HeroSection } from '@/components/hero-section'
import { FeaturesSection } from '@/components/features-section'
import { RolesSection } from '@/components/roles-section'
import { SecuritySection } from '@/components/security-section'
import { HowItWorksSection } from '@/components/how-it-works-section'
import { CtaSection } from '@/components/cta-section'
import { Footer } from '@/components/footer'

export default function Home() {
  return (
    <main className="min-h-screen">
      <Navbar />
      <HeroSection />
      <FeaturesSection />
      <RolesSection />
      <SecuritySection />
      <HowItWorksSection />
      <CtaSection />
      <Footer />
    </main>
  )
}
