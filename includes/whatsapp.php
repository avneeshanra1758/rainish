<?php
/** Floating WhatsApp button */
$wa_default = whatsapp_link('Hello ' . $SITE['company_name'] . ', I would like to know more about your aluminium and uPVC windows and doors.');
?>
<a href="<?= e($wa_default) ?>"
   class="whatsapp-float"
   target="_blank"
   rel="noopener noreferrer"
   aria-label="Chat on WhatsApp">
  <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
</a>
