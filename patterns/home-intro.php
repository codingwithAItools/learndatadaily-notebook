<?php
/**
 * Title: Home author card with photo
 * Slug: learndatadaily-notebook/home-intro
 * Categories: text
 * Inserter: no
 */
?>
<!-- wp:group {"className":"is-style-notebook-card ldd-author","style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-notebook-card ldd-author"><!-- wp:group {"style":{"spacing":{"blockGap":"16px"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:image {"width":"84px","height":"84px","scale":"cover","style":{"border":{"width":"1.5px","color":"var:preset|color|ink"}}} -->
<figure class="wp-block-image is-resized has-custom-border"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/author.jpg' ) ); ?>" alt="Portrait of Minhaj Ahmed, author of Learn Data Daily" style="border-color:var(--wp--preset--color--ink);border-width:1.5px;object-fit:cover;width:84px;height:84px" width="84" height="84"/></figure>
<!-- /wp:image -->

<!-- wp:group {"style":{"spacing":{"blockGap":"2px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"ldd-kicker"} -->
<p class="ldd-kicker">Written by</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontWeight":"700"}},"fontSize":"large"} -->
<p class="has-large-font-size" style="font-weight:700">Minhaj Ahmed</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"style":{"color":{"text":"var:preset|color|ink-soft"}}} -->
<p class="has-text-color" style="color:var(--wp--preset--color--ink-soft)">Google-certified in Advanced Data Analytics, with intermediate SQL and Python. I write practical tutorials on data analysis and share short versions with more than 16,000 followers on TikTok.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"}}} -->
<p style="font-weight:600"><a href="/about/">About the author</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
