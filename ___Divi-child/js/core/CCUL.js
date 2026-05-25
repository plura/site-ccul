$( function() {

	"use strict";

	var is_research_module = function() {

			var regex_match = $('body').attr('class').match(/page-id-([0-9]+)/);

			if ( regex_match ) {

				return CCUL_RESEARCH_IDS.indexOf( Number( regex_match[1] ) ) !== -1;
			
			}

			return false;

		},


		init = function() {

			var modules = [];

			if ( is_research_module() ) {

				modules.push( new ccul.modules.ResearchModule() );

			}

		};


	init();


} );




