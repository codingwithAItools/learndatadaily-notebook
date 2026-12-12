<?php
/**
 * Title: Home intro with photo
 * Slug: learndatadaily-notebook/home-intro
 * Categories: text
 * Inserter: no
 */
?>
<!-- wp:group {"align":"wide","className":"is-style-notebook-card","style":{"spacing":{"padding":{"top":"24px","bottom":"24px","left":"24px","right":"24px"},"blockGap":"28px","margin":{"bottom":"72px"}}},"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"}} -->
<div class="wp-block-group alignwide is-style-notebook-card" style="margin-bottom:72px;padding-top:24px;padding-right:24px;padding-bottom:24px;padding-left:24px"><!-- wp:image {"width":"150px","height":"150px","scale":"cover","style":{"border":{"width":"1.5px","color":"var:preset|color|ink"}}} -->
<figure class="wp-block-image is-resized has-custom-border"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/photo-placeholder.svg' ) ); ?>" alt="Photo of the author" style="border-color:var(--wp--preset--color--ink);border-width:1.5px;object-fit:cover;width:150px;height:150px"/></figure>
<!-- /wp:image -->

<!-- wp:group {"style":{"spacing":{"blockGap":"6px"},"layout":{"selfStretch":"fill"}},"layout":{"type":"constrained","contentSize":"720px","justifyContent":"left"}} -->
<div class="wp-block-group"><!-- wp:paragraph -->
<p><strong>Hi, I'm [Your name].</strong> This is my notebook from learning data in public. I share what clicked, what didn't and the mistakes in between, so you don't have to make them all yourself.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-handwritten-note"} -->
<p class="is-style-handwritten-note">You're learning alongside me. <a href="/about/">Read my story</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
