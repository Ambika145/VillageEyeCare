<?php
/**
 * Main fallback template.
 *
 * Used for any view that does not have a more specific template
 * (blog index, single posts, archives, search). The landing page
 * is rendered by front-page.php.
 *
 * @package Village_Eyecare
 */

get_header();
?>

<main class="site-main" style="padding:120px 8% 100px; max-width:820px; margin:0 auto;">
	<?php if ( have_posts() ) : ?>

		<?php if ( is_home() && ! is_front_page() ) : ?>
			<header class="page-header" style="margin-bottom:48px;">
				<div class="label">Blog</div>
				<h1 class="section-title"><strong><?php single_post_title(); ?></strong></h1>
			</header>
		<?php endif; ?>

		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class(); ?> style="margin-bottom:56px;">
				<h2 class="section-title" style="font-size:28px;margin-bottom:16px;">
					<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
				</h2>
				<div class="body-text">
					<?php the_excerpt(); ?>
				</div>
				<p style="margin-top:16px;">
					<a href="<?php the_permalink(); ?>" class="btn-primary">Read More</a>
				</p>
			</article>
			<?php
		endwhile;

		the_posts_pagination(
			array(
				'mid_size'  => 2,
				'prev_text' => __( 'Previous', 'villageeyecare' ),
				'next_text' => __( 'Next', 'villageeyecare' ),
			)
		);
		?>

	<?php else : ?>

		<header class="page-header" style="margin-bottom:24px;">
			<h1 class="section-title"><strong><?php esc_html_e( 'Nothing Found', 'villageeyecare' ); ?></strong></h1>
		</header>
		<p class="body-text"><?php esc_html_e( 'No content is available here yet. Please check back soon.', 'villageeyecare' ); ?></p>

	<?php endif; ?>
</main>

<?php
get_footer();
