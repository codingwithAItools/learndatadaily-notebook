<?php
/**
 * Title: About intro with polaroid photo
 * Slug: learndatadaily-notebook/about-intro
 * Categories: text
 * Inserter: no
 */
?>
<!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"padding":{"top":"48px","bottom":"72px"},"blockGap":{"left":"56px"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center" style="padding-top:48px;padding-bottom:72px"><!-- wp:column {"verticalAlignment":"center","width":"32%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:32%"><!-- wp:image {"aspectRatio":"1","scale":"cover","className":"is-style-polaroid"} -->
<figure class="wp-block-image is-style-polaroid"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/photo-placeholder.svg' ) ); ?>" alt="Photo of the author" style="aspect-ratio:1;object-fit:cover"/><figcaption class="wp-element-caption">me, mid-query</figcaption></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"68%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:68%"><!-- wp:heading {"level":1,"fontSize":"xx-large","style":{"typography":{"fontSize":"clamp(40px, 5vw, 60px)"}}} -->
<h1 class="wp-block-heading" style="font-size:clamp(40px, 5vw, 60px)">Hi, I'm [Your name]. This is my notebook.</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"large","style":{"color":{"text":"var:preset|color|ink-soft"}}} -->
<p class="has-text-color has-large-font-size" style="color:var(--wp--preset--color--ink-soft)">I'm working towards my first data analyst role. Everything I learn, I write up here as a short lesson and film as a 60-second TikTok, so you can learn alongside me instead of on your own.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"large","style":{"color":{"text":"var:preset|color|ink-soft"}}} -->
<p class="has-text-color has-large-font-size" style="color:var(--wp--preset--color--ink-soft)">[One or two lines of your story: where you started and why data.]</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-handwritten-note"} -->
<p class="is-style-handwritten-note">If I can learn this, so can you.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"style":{"spacing":{"blockGap":"22px"}}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#">Follow on TikTok</a></div>
<!-- /wp:button -->

<!-- wp:button {"style":{"border":{"width":"0px"},"shadow":"none","color":{"background":"transparent"}}} -->
<div class="wp-block-button"><a class="wp-block-button__link has-background wp-element-button" href="#" style="border-width:0px;background-color:transparent;box-shadow:none;text-decoration:underline">See my GitHub</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
