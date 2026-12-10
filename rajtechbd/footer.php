<?php
/**
 * Footer template for RajTech BD Limited theme
 *
 * @package RajTech_BD
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$theme_uri        = get_template_directory_uri();
$home_url         = esc_url( home_url( '/' ) );
$about_url        = esc_url( home_url( '/about/' ) );
$services_url     = esc_url( home_url( '/services/' ) );
$portfolio_url    = esc_url( home_url( '/portfolio/' ) );
$blog_url         = esc_url( home_url( '/blog/' ) );
$faq_url          = esc_url( home_url( '/faq/' ) );
$contact_url      = esc_url( home_url( '/contact/' ) );
$privacy_url      = esc_url( home_url( '/privacy-policy/' ) );
$terms_url        = esc_url( home_url( '/terms-and-conditions/' ) );
$payment_url      = esc_url( home_url( '/payment-system/' ) );
$career_url       = esc_url( home_url( '/career/' ) );
$nestapi_url      = function_exists( 'rajtechbd_get_page_url' ) ? rajtechbd_get_page_url( 'nestapi' ) : esc_url( home_url( '/nestapi/' ) );
?>

  <!-- ================= ARCHITECTURAL OBSIDIAN FOOTER ================= -->
  <footer id="contact-footer" class="bg-[#080707] pt-20 pb-12 text-white border-t border-[#27272A]">
    <div class="max-w-[1280px] mx-auto px-6">

      <!-- 4-Column Precision Architectural Grid -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 pb-16 border-b border-[#27272A]">
        
        <!-- Col 1: Brand & Limited Company Identification (4 cols) -->
        <div class="lg:col-span-4 flex flex-col items-start">
          <a href="<?php echo $home_url; ?>" class="inline-block mb-5" aria-label="RajTech BD Limited Homepage">
            <img src="https://rajtechbd.com/wp-content/uploads/2024/07/white-logo.png" 
                 alt="RajTech BD Limited" 
                 width="280"
                 height="67"
                 loading="lazy"
                 decoding="async"
                 class="h-10 w-auto max-w-[240px] object-contain"
                 style="aspect-ratio: 300 / 72;"
                 onerror="this.onerror=null;this.src='<?php echo esc_url( $theme_uri . '/assets/images/rajtechbd-logo-white.svg' ); ?>';">
          </a>
          
          <div class="inline-flex items-center gap-2 px-2.5 py-1 rounded-[2px] bg-[#141313] border border-[#27272A] text-[#E4E4E7] text-[10.5px] font-mono-tag font-bold uppercase tracking-wider mb-5">
            <span class="w-1.5 h-1.5 rounded-[1px] bg-[#C4112F]" aria-hidden="true"></span>
            RAJTECH BD LIMITED &bull; INCORPORATED IN BD
          </div>

          <p class="text-sm text-[#A1A1AA] leading-relaxed mb-6 font-normal">
            A premier software engineering, enterprise ERP, modern web, and AI system development limited company based in Kuril, Vatara, Dhaka-1229, Bangladesh. Delivering battle-tested digital systems and zero technical debt since 2018.
          </p>
          
          <div class="text-sm text-[#A1A1AA] space-y-2 mb-6">
            <p><strong class="text-white font-semibold">Primary Email:</strong> <a href="mailto:info@rajtechbd.com" class="hover:text-[#C4112F] transition-colors">info@rajtechbd.com</a></p>
            <p><strong class="text-white font-semibold">Phone / WhatsApp:</strong> <a href="https://wa.me/8801758522846" class="hover:text-[#C4112F] transition-colors" target="_blank" rel="noopener">+8801758522846</a></p>
            <p><strong class="text-white font-semibold">Headquarters:</strong> House Kha-92/1, Kuril, Vatara, Dhaka-1229, Bangladesh.</p>
          </div>

          <!-- Social Media Links -->
          <div class="flex items-center gap-2.5" aria-label="RajTech BD Social Media">
            <a href="https://www.linkedin.com/company/rajtechbd/"
               target="_blank"
               rel="noopener noreferrer"
               aria-label="RajTech BD Limited on LinkedIn"
               class="inline-flex items-center gap-2 px-3.5 py-2 rounded-[2px] bg-[#141313] border border-[#27272A] text-xs font-mono-tag font-semibold text-[#D4D4D8] hover:text-white hover:border-[#C4112F] transition-colors">
              <svg class="w-3.5 h-3.5 fill-current shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/>
              </svg>
              <span>LinkedIn</span>
            </a>
            <a href="https://www.facebook.com/rajtechbd/"
               target="_blank"
               rel="noopener noreferrer"
               aria-label="RajTech BD Limited on Facebook"
               class="inline-flex items-center gap-2 px-3.5 py-2 rounded-[2px] bg-[#141313] border border-[#27272A] text-xs font-mono-tag font-semibold text-[#D4D4D8] hover:text-white hover:border-[#C4112F] transition-colors">
              <svg class="w-3.5 h-3.5 fill-current shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12c0 4.84 3.44 8.87 8 9.8V15H8v-3h2V9.5C10 7.57 11.57 6 13.5 6H16v3h-2c-.55 0-1 .45-1 1v2h3v3h-3v6.95c5.05-.5 9-4.76 9-9.95z"/>
              </svg>
              <span>Facebook</span>
            </a>
          </div>
        </div>

        <!-- Col 2: Enterprise Systems & AI (3 cols) -->
        <div class="lg:col-span-3 lg:border-l lg:border-[#27272A] lg:pl-8">
          <h4 class="text-xs font-bold text-white uppercase tracking-[0.14em] mb-5 font-mono-tag flex items-center gap-2">
            <span class="w-1.5 h-1.5 rounded-[1px] bg-[#C4112F]" aria-hidden="true"></span>
            Core Systems &amp; AI
          </h4>
          <ul class="space-y-3 text-sm text-[#A1A1AA] list-none p-0 m-0">
            <li><a href="<?php echo $services_url; ?>#solutions" class="hover:text-white transition-colors">Custom Modular ERP Systems</a></li>
            <li><a href="<?php echo $services_url; ?>#inventory" class="hover:text-white transition-colors">Multi-Warehouse Inventory</a></li>
            <li><a href="<?php echo $services_url; ?>#ai-systems" class="hover:text-white transition-colors">Autonomous AI Agent Pipelines</a></li>
            <li><a href="<?php echo $services_url; ?>#finance" class="hover:text-white transition-colors">Corporate Finance &amp; Billing</a></li>
            <li><a href="<?php echo $services_url; ?>#lms" class="hover:text-white transition-colors">High-Scale LMS &amp; EdTech</a></li>
            <li><a href="<?php echo $nestapi_url; ?>" class="hover:text-white transition-colors">NestAPI Framework (Open Source)</a></li>
          </ul>
        </div>

        <!-- Col 3: Modern Web & Growth (3 cols) -->
        <div class="lg:col-span-3 lg:border-l lg:border-[#27272A] lg:pl-8">
          <h4 class="text-xs font-bold text-white uppercase tracking-[0.14em] mb-5 font-mono-tag flex items-center gap-2">
            <span class="w-1.5 h-1.5 rounded-[1px] bg-[#C4112F]" aria-hidden="true"></span>
            Modern Web &amp; Growth
          </h4>
          <ul class="space-y-3 text-sm text-[#A1A1AA] list-none p-0 m-0">
            <li><a href="<?php echo $services_url; ?>#optimization" class="hover:text-white transition-colors">WordPress &amp; WooCommerce Speed</a></li>
            <li><a href="<?php echo $services_url; ?>#optimization" class="hover:text-white transition-colors">Shopify Plus &amp; Headless Stores</a></li>
            <li><a href="<?php echo $services_url; ?>#optimization" class="hover:text-white transition-colors">Cross-Platform Flutter &amp; Mobile Apps</a></li>
            <li><a href="<?php echo $services_url; ?>#services" class="hover:text-white transition-colors">Sales Development &amp; CRM Funnels</a></li>
            <li><a href="<?php echo $services_url; ?>#services" class="hover:text-white transition-colors">Technical SEO &amp; Core Web Vitals</a></li>
          </ul>
        </div>

        <!-- Col 4: Corporate & Legal Governance (2 cols) -->
        <div class="lg:col-span-2 lg:border-l lg:border-[#27272A] lg:pl-8">
          <h4 class="text-xs font-bold text-white uppercase tracking-[0.14em] mb-5 font-mono-tag flex items-center gap-2">
            <span class="w-1.5 h-1.5 rounded-[1px] bg-[#C4112F]" aria-hidden="true"></span>
            Company &amp; Legal
          </h4>
          <ul class="space-y-2.5 text-sm text-[#A1A1AA] list-none p-0 m-0">
            <li><a href="<?php echo $about_url; ?>" class="hover:text-white transition-colors">About &amp; Leadership</a></li>
            <li><a href="<?php echo $portfolio_url; ?>" class="hover:text-white transition-colors">Portfolio &amp; Case Studies</a></li>
            <li><a href="<?php echo $blog_url; ?>" class="hover:text-white transition-colors">Engineering Blog</a></li>
            <li><a href="<?php echo $faq_url; ?>" class="hover:text-white transition-colors">FAQ &amp; Knowledge Base</a></li>
            <li><a href="<?php echo $payment_url; ?>" class="hover:text-white transition-colors">Payment Methods &amp; System</a></li>
            <li><a href="<?php echo $career_url; ?>" class="hover:text-white transition-colors">Careers &amp; Opportunities</a></li>
            <li><button type="button" data-open-meeting-modal class="hover:text-[#C4112F] transition-colors bg-transparent border-0 p-0 text-left text-white font-semibold cursor-pointer font-inherit">Book a Meeting</button></li>
            <li><a href="<?php echo $contact_url; ?>" class="hover:text-white transition-colors">Contact Office</a></li>
            <li><a href="<?php echo $privacy_url; ?>" class="hover:text-white transition-colors">Privacy Policy</a></li>
            <li><a href="<?php echo $terms_url; ?>" class="hover:text-white transition-colors">Terms &amp; Conditions</a></li>
            <li><a href="<?php echo $contact_url; ?>" class="hover:text-white transition-colors">24/7 SLA Guarantees</a></li>
          </ul>
        </div>

      </div>

      <!-- Bottom Bar with Bangladesh Limited Company Copyright -->
      <div class="pt-8 flex flex-col md:flex-row items-start md:items-center justify-between text-xs text-[#71717A] gap-4">
        <div>
          <p class="m-0 text-[#D4D4D8] font-medium">
            © 2018 - <?php echo date( 'Y' ); ?> <strong class="text-white">RajTech BD Limited</strong> (Registered in Bangladesh under the Companies Act, 1994). All Rights Reserved.
          </p>
          <p class="m-0 text-[#71717A] text-[11px] mt-1">
            A Premier Software Engineering, Enterprise ERP, Modern Web &amp; AI Systems Development Limited Company. Kuril, Vatara, Dhaka-1229.
          </p>
        </div>
        <div class="flex flex-wrap items-center gap-4 font-mono-tag text-[11px] text-[#A1A1AA]">
          <a href="<?php echo $privacy_url; ?>" class="hover:text-white transition-colors">Privacy</a>
          <span class="text-[#27272A]">/</span>
          <a href="<?php echo $terms_url; ?>" class="hover:text-white transition-colors">Terms</a>
          <span class="text-[#27272A]">/</span>
          <span class="text-[#C4112F] font-semibold">Old-Fashioned Discipline &bull; Modern AI Systems</span>
        </div>
      </div>

    </div>
  </footer>

  <!-- ================= FLOATING WHATSAPP SUPPORT BUTTON (BOTTOM-RIGHT, OFFICIAL GREEN) ================= -->
  <aside class="rajtech-whatsapp-float fixed bottom-5 right-5 sm:bottom-6 sm:right-6 z-50 flex items-center print:hidden" aria-label="WhatsApp Quick Support">
    <a href="https://wa.me/8801758522846?text=Hello%20RajTech%20BD%20team,%20I%20would%20like%20to%20discuss%20a%20software%20project" 
       target="_blank" 
       rel="noopener" 
       aria-label="Chat with RajTech BD Limited Engineers on WhatsApp"
       class="relative inline-flex items-center gap-2.5 bg-[#25D366] hover:bg-[#1EBE5D] text-white px-4 py-3 rounded-[2px] border border-[#1DA851] shadow-lg transition-all duration-200 hover:-translate-y-0.5 group">

      <!-- WhatsApp Official Icon -->
      <svg class="w-5 h-5 fill-current text-white flex-shrink-0" viewBox="0 0 24 24" aria-hidden="true">
        <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
      </svg>

      <!-- Text Label -->
      <span class="font-bold text-xs tracking-wide flex flex-col leading-tight pr-0.5 text-white">
        <span class="text-[9px] uppercase font-mono-tag tracking-wider text-white/90 hidden sm:block">Instant SLA Chat</span>
        <span class="font-mono-tag uppercase tracking-wider text-[11px] text-white">WhatsApp</span>
      </span>
    </a>
  </aside>

  <?php wp_footer(); ?>
</body>
</html>
