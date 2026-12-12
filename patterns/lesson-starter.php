<?php
/**
 * Title: New lesson (notebook page)
 * Slug: learndatadaily-notebook/lesson-starter
 * Categories: text
 * Block Types: core/post-content
 * Post Types: post
 * Keywords: lesson, tutorial, starter
 * Description: A starting layout for a new lesson: intro, explanation, code, a handwritten tip, a practice question and a course recommendation.
 */
?>
<!-- wp:paragraph {"fontSize":"large","style":{"color":{"text":"var:preset|color|ink-soft"}}} -->
<p class="has-text-color has-large-font-size" style="color:var(--wp--preset--color--ink-soft)">[One or two sentences: what this lesson teaches and why it is useful.]</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">[First idea]</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>[Explain it in plain words.]</p>
<!-- /wp:paragraph -->

<!-- wp:code -->
<pre class="wp-block-code"><code>SELECT column_name
FROM table_name;</code></pre>
<!-- /wp:code -->

<!-- wp:paragraph {"className":"is-style-handwritten-note"} -->
<p class="is-style-handwritten-note">I kept making this mistake: [what tripped you up, and the fix].</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"is-style-your-turn","style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-your-turn"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Your turn</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>[Your practice question.]</p>
<!-- /wp:paragraph -->

<!-- wp:details -->
<details class="wp-block-details"><summary>Show the answer</summary><!-- wp:code -->
<pre class="wp-block-code"><code>[The answer.]</code></pre>
<!-- /wp:code --></details>
<!-- /wp:details --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-notebook-card","style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-notebook-card"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Learn it properly</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>The course I'm taking alongside these notes: <a href="#" rel="sponsored"><strong>[Course name]</strong></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"small","style":{"color":{"text":"var:preset|color|muted"}}} -->
<p class="has-text-color has-small-font-size" style="color:var(--wp--preset--color--muted)">Affiliate link: I may earn a small commission at no extra cost to you.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
