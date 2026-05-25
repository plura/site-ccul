<?php if ( 'on' == et_get_option( 'divi_back_to_top', 'false' ) ) : ?>

	<span class="et_pb_scroll_top et-pb-icon"></span>

<?php endif;

if ( ! is_page_template( 'page-template-blank.php' ) ) : ?>

			<footer id="main-footer">
				<?php get_sidebar( 'footer' ); ?>


		<?php
			if ( has_nav_menu( 'footer-menu' ) ) : ?>

				<div id="et-footer-nav">
					<div class="container">
						<?php
							wp_nav_menu( array(
								'theme_location' => 'footer-menu',
								'depth'          => '1',
								'menu_class'     => 'bottom-nav',
								'container'      => '',
								'fallback_cb'    => '',
							) );
						?>
					</div>
				</div> <!-- #et-footer-nav -->

			<?php endif; ?>

				<div id="footer-bottom">
					<div class="container clearfix">
				<?php
					if ( false !== et_get_option( 'show_footer_social_icons', true ) ) {
						get_template_part( 'includes/social_icons', 'footer' );
					}
				?>

						<p id="footer-info">Design by <a href="http://catarinazimbarra.com/">Catarina Zimbarra</a> | Dev by <a href="http://plura.pt">Plura™</a> | © 2016 Centro Cardiovascular da Universidade de Lisboa</p>

					</div>	<!-- .container -->

				</div>


				<div class="special-thanks">

					<a href="https://www.medicina.ulisboa.pt/"><img src="<?php echo get_stylesheet_directory_uri(); ?>/images/new/Univeridade_Lisboa_FaculdadeMedicina.svg" alt=""></a>
					<a href="https://www.ccul.pt/"><img src="<?php echo get_stylesheet_directory_uri(); ?>/images/new/ccul_logo_final.png" alt=""></a>
					<a href="https://www.aidfm.pt/" title="Associação Para Investigação, Desenvolvimento Da Faculdade De Medicina"><img src="<?php echo get_stylesheet_directory_uri(); ?>/images/Logo-AIDFM.png" /></a>
					<a href="https://www.fct.pt/"><img src="<?php echo get_stylesheet_directory_uri(); ?>/images/new/2022_FCT_Logo_A_horizontal_preto_trimmed.png" alt=""></a>

<!-- 
					<a href="https://www.ulisboa.pt/"" title="Universiade de Lisboa"><img src="<?php echo get_stylesheet_directory_uri(); ?>/images/ulisboa1.svg" /></a>	

					<a href="http://www.medicina.ulisboa.pt/" title="Faculdade de Medicina da Universidade de Lisboa"><img src="<?php echo get_stylesheet_directory_uri(); ?>/images/med1.svg" /></a>

					<a href="https://www.fct.pt/" title="Fundação para a Ciência e a Tecnologia"><img src="<?php echo get_stylesheet_directory_uri(); ?>/images/FCT_logo.jpg" /></a> -->

					<!--<a href="https://www.fct.pt/" title="Fundação para a Ciência e a Tecnologia"><img src="<?php echo get_stylesheet_directory_uri(); ?>/images/2017_FCT_H_cor.png" /></a>-->			

				</div><!-- .partners -->


			</footer> <!-- #main-footer -->
		</div> <!-- #et-main-area -->

<?php endif; // ! is_page_template( 'page-template-blank.php' ) ?>

	</div> <!-- #page-container -->

	<?php wp_footer(); ?>
</body>
</html>