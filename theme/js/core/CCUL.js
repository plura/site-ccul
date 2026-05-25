document.addEventListener( 'DOMContentLoaded', function() {

	//modules
	let modules = [],

		has_member_module = () => {

			const regex_match = document.body.getAttribute('class').match(/page-id-([0-9]+)/);

			if ( regex_match ) {

				return CCUL_RESEARCH_IDS.indexOf( Number( regex_match[1] ) ) !== -1;
			
			}

			return false;

		};

	if( document.body.classList.contains('home') ) {

		modules.push( new ccul.modules.Home() );

	} else if ( has_member_module() ) {

		modules.push( new ccul.modules.MemberModal() );

	}

	//fancyapps
	document.querySelectorAll('.blocks-gallery-grid').forEach( (gallery, index) => {

		const id = `i${index}-${ Date.now() }`;

		gallery.querySelectorAll('.blocks-gallery-item img').forEach( img => img.setAttribute('data-fancybox', id));

		Fancybox.bind(`[data-fancybox="${id}"]`);

		console.log(id);

	});



});


