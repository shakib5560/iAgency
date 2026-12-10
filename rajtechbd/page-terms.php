<?php
/**
 * Template Name: Terms & Conditions - RajTech BD Ltd.
 *
 * @package RajTech_BD
 */

get_header();

if ( rajtechbd_is_elementor_active() ) :
    while ( have_posts() ) :
        the_post();
        ?>
        <main id="primary" class="site-main w-full">
            <?php the_content(); ?>
        </main>
        <?php
    endwhile;
else :
?>

<main id="primary" class="site-main">

  <!-- Pure White Header Banner -->
  <section class="bg-white py-16 border-b border-[#E4E4E7]">
    <div class="max-w-[960px] mx-auto px-6">
      <nav class="flex items-center gap-2 text-xs font-mono-tag text-[#71717A] mb-6" aria-label="Breadcrumb">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-[#080707] transition-colors">Home</a>
        <span>/</span>
        <span class="text-[#C4112F] font-semibold">Terms &amp; Conditions</span>
      </nav>

      <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[#C4112F] text-[11px] font-mono-tag font-bold tracking-[0.12em] uppercase mb-4">
        <span class="w-1.5 h-1.5 rounded-[1px] bg-[#C4112F]" aria-hidden="true"></span>
        <span>LEGAL &amp; COMMERCIAL CONTRACT TERMS</span>
      </div>
      <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-[#080707] tracking-[-0.03em] mb-3">
        Terms &amp; Conditions of Service
      </h1>
      <p class="text-xs font-mono-tag text-[#71717A]">
        Effective Date: January 1, 2026 &bull; RajTech BD Limited (Incorporated in Dhaka, Bangladesh)
      </p>
    </div>
  </section>

  <!-- Legal Body -->
  <article class="py-16 bg-white">
    <div class="max-w-[960px] mx-auto px-6 entry-content text-[16px] leading-[1.82] text-[#323232]">
      
      <div class="bg-[#FAFAFA] border border-[#E4E4E7] border-l-2 border-l-[#C4112F] p-5 rounded-r-[2px] mb-10">
        <p class="text-sm m-0 text-[#080707]">
          <strong>Corporate Overview:</strong> These Terms and Conditions govern the provision of software engineering, custom ERP platforms, web development, mobile applications, and AI system engineering provided by <strong>RajTech BD Limited</strong> (Registration in Bangladesh under the Companies Act, 1994).
        </p>
      </div>

      <h2>1. Engagement &amp; Agile Milestone Delivery</h2>
      <p>
        Every custom development engagement is governed by an approved <strong>System Architecture Specification &amp; Statement of Work (SOW)</strong>. Work is conducted in transparent two-week agile sprints with bi-weekly review demos and milestone sign-offs.
      </p>

      <h2>2. Intellectual Property &amp; Source Code Ownership</h2>
      <p>
        Unlike restrictive SaaS vendors that trap clients in recurring per-seat subscriptions:
      </p>
      <ul>
        <li>Upon receipt of final milestone payment, <strong>100% perpetual ownership of the custom source code, database architectures, and design assets</strong> transfers irrevocably to the client.</li>
        <li>Clients retain full freedom to host on premise, deploy across private cloud providers (AWS, DigitalOcean, Google Cloud), or maintain internally without per-seat licensing penalties.</li>
      </ul>

      <h2>3. Code Quality, Bug-Fix Warranty &amp; SLAs</h2>
      <p>
        RajTech BD Limited prides itself on senior craftsmanship and old-fashioned engineering discipline:
      </p>
      <ul>
        <li><strong>Standard Post-Launch Warranty:</strong> All production deliveries include a contractual 60 to 90-day defect remediation warranty at zero additional cost.</li>
        <li><strong>Contractual 24/7 SLA Coverage:</strong> Enterprise deployments with active SLA retainers enjoy guaranteed sub-15 minute critical incident response, automated nightly off-site backups, and ongoing security patching.</li>
      </ul>

      <h2>4. Payment Terms &amp; Invoicing</h2>
      <p>
        Invoices are denominated in Bangladesh Taka (BDT) or United States Dollars (USD) as agreed in writing. Payments may be remitted via corporate bank transfer, RTGS/BEFTN, or approved corporate gateways with valid VAT chalans issued in accordance with National Board of Revenue (NBR) compliance.
      </p>

      <h2>5. Governing Law &amp; Jurisdiction</h2>
      <p>
        These terms and any dispute arising out of technical contracts shall be governed by and construed in accordance with the <strong>laws of the People's Republic of Bangladesh</strong>. Both parties submit to the exclusive jurisdiction of the competent courts of Dhaka, Bangladesh.
      </p>

      <h2>6. Corporate Contacts</h2>
      <div class="bg-[#FAFAFA] p-6 rounded-[2px] border border-[#E4E4E7] not-italic">
        <p class="m-0"><strong class="text-[#080707]">RajTech BD Limited</strong></p>
        <p class="m-0">Corporate Headquarters: House Kha-92/1, Kuril, Vatara, Dhaka-1229, Bangladesh.</p>
        <p class="m-0">Primary Email: <a href="mailto:info@rajtechbd.com">info@rajtechbd.com</a></p>
        <p class="m-0">Telephone / WhatsApp: <a href="https://wa.me/8801758522846">+8801758522846</a></p>
      </div>

    </div>
  </article>

</main>

<?php
endif;
get_footer();
