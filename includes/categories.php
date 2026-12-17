<?php
/**
 * Logo categories (industries) shown in the drop-down. Built in, so opening
 * the Logo Maker page sends nothing to the service.
 *
 * @package OneDollarLogoMaker
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Category slug => label.
 *
 * @return array
 */
function odlm_categories() {
	return array(
		'abstract'                        => __( 'Abstract', 'onedollarlogomaker-logo-maker' ),
		'ai-future-tech'                  => __( 'AI & Future Tech', 'onedollarlogomaker-logo-maker' ),
		'transport-automotive'            => __( 'Automotive & Vehicle', 'onedollarlogomaker-logo-maker' ),
		'transport-aviation'              => __( 'Aviation & Travel Vehicle', 'onedollarlogomaker-logo-maker' ),
		'barber-salon'                    => __( 'Barber & Salon', 'onedollarlogomaker-logo-maker' ),
		'beauty-spa'                      => __( 'Beauty & Spa', 'onedollarlogomaker-logo-maker' ),
		'beverages'                       => __( 'Beverage & Drink', 'onedollarlogomaker-logo-maker' ),
		'animals-birds'                   => __( 'Birds', 'onedollarlogomaker-logo-maker' ),
		'transport-maritime-boats'        => __( 'Boat & Maritime', 'onedollarlogomaker-logo-maker' ),
		'community-charity'               => __( 'Charity & Community', 'onedollarlogomaker-logo-maker' ),
		'church-religion'                 => __( 'Church & Faith', 'onedollarlogomaker-logo-maker' ),
		'technology-communications'       => __( 'Communication & Mobile Tech', 'onedollarlogomaker-logo-maker' ),
		'technology-computers-networking' => __( 'Computers, IT & Networking', 'onedollarlogomaker-logo-maker' ),
		'construction'                    => __( 'Construction', 'onedollarlogomaker-logo-maker' ),
		'consulting-corporate'            => __( 'Consulting & Corporate', 'onedollarlogomaker-logo-maker' ),
		'education'                       => __( 'Education', 'onedollarlogomaker-logo-maker' ),
		'entertainment-media'             => __( 'Entertainment & Media', 'onedollarlogomaker-logo-maker' ),
		'events-creators'                 => __( 'Event & Party', 'onedollarlogomaker-logo-maker' ),
		'agriculture-farming'             => __( 'Farm & Agriculture', 'onedollarlogomaker-logo-maker' ),
		'fashion'                         => __( 'Fashion & Clothing', 'onedollarlogomaker-logo-maker' ),
		'financial-services'              => __( 'Finance & Money', 'onedollarlogomaker-logo-maker' ),
		'furniture-interior'              => __( 'Furniture & Interior', 'onedollarlogomaker-logo-maker' ),
		'gaming'                          => __( 'Gaming & Esports', 'onedollarlogomaker-logo-maker' ),
		'geometric'                       => __( 'Geometric', 'onedollarlogomaker-logo-maker' ),
		'fitness-gym'                     => __( 'Gym & Fitness', 'onedollarlogomaker-logo-maker' ),
		'health-fitness'                  => __( 'Health & Wellness', 'onedollarlogomaker-logo-maker' ),
		'classic-heraldry'                => __( 'Heraldry & Crest', 'onedollarlogomaker-logo-maker' ),
		'historical-heritage'             => __( 'Historical & Heritage', 'onedollarlogomaker-logo-maker' ),
		'home-services'                   => __( 'Home Services', 'onedollarlogomaker-logo-maker' ),
		'animals-horses'                  => __( 'Horses', 'onedollarlogomaker-logo-maker' ),
		'industrial-engineering'          => __( 'Industrial & Engineering', 'onedollarlogomaker-logo-maker' ),
		'kids-parenting'                  => __( 'Kids, Baby & Parenting', 'onedollarlogomaker-logo-maker' ),
		'law-legal-services'              => __( 'Law Firm & Legal Services', 'onedollarlogomaker-logo-maker' ),
		'letters-typographic'             => __( 'Letter & Monogram', 'onedollarlogomaker-logo-maker' ),
		'line-art'                        => __( 'Line Art', 'onedollarlogomaker-logo-maker' ),
		'animals-marine'                  => __( 'Marine Animals', 'onedollarlogomaker-logo-maker' ),
		'mascot-cartoon'                  => __( 'Mascot & Cartoon', 'onedollarlogomaker-logo-maker' ),
		'medical-healthcare'              => __( 'Medical & Healthcare', 'onedollarlogomaker-logo-maker' ),
		'minimal'                         => __( 'Minimalist', 'onedollarlogomaker-logo-maker' ),
		'nature-mountains'                => __( 'Mountain & Outdoor', 'onedollarlogomaker-logo-maker' ),
		'music-band'                      => __( 'Music & Band', 'onedollarlogomaker-logo-maker' ),
		'nature-general'                  => __( 'Nature', 'onedollarlogomaker-logo-maker' ),
		'people'                          => __( 'People & Figure', 'onedollarlogomaker-logo-maker' ),
		'animals-pets'                    => __( 'Pets', 'onedollarlogomaker-logo-maker' ),
		'arts-media-photography'          => __( 'Photography, Art & Media', 'onedollarlogomaker-logo-maker' ),
		'nature-plants'                   => __( 'Plant, Flower & Tree', 'onedollarlogomaker-logo-maker' ),
		'real-estate'                     => __( 'Real Estate', 'onedollarlogomaker-logo-maker' ),
		'restaurants-food'                => __( 'Restaurant & Food', 'onedollarlogomaker-logo-maker' ),
		'retail-shopping'                 => __( 'Retail & Shopping', 'onedollarlogomaker-logo-maker' ),
		'technology-robotics'             => __( 'Robotics & Space', 'onedollarlogomaker-logo-maker' ),
		'royal-luxury'                    => __( 'Royal & Luxury', 'onedollarlogomaker-logo-maker' ),
		'security'                        => __( 'Security', 'onedollarlogomaker-logo-maker' ),
		'sports-general'                  => __( 'Sports', 'onedollarlogomaker-logo-maker' ),
		'sports-mascot'                   => __( 'Sports Mascot', 'onedollarlogomaker-logo-maker' ),
		'sports-fitness-general'          => __( 'Sports, Pool & Recreation', 'onedollarlogomaker-logo-maker' ),
		'technology-general'              => __( 'Technology', 'onedollarlogomaker-logo-maker' ),
		'transport-general'               => __( 'Transport & Mobility', 'onedollarlogomaker-logo-maker' ),
		'travel-tourism'                  => __( 'Travel & Tourism', 'onedollarlogomaker-logo-maker' ),
		'vintage-retro'                   => __( 'Vintage & Retro', 'onedollarlogomaker-logo-maker' ),
		'animals-wild'                    => __( 'Wild Animals', 'onedollarlogomaker-logo-maker' ),
	);
}
