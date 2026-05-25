plura.obj('ccul.modules.MemberModal', function( options ) {

	"use strict";

	var modal, ui_slider, ui_team_members,


		refresh_modal = function ( source ) {

			let title = source.querySelector('h4').textContent, text = [];

			source.querySelectorAll('p').forEach( element => text.push( element.cloneNode(true) ) );

			modal.show({title: title, body: text});

		},


		eventTeamMemberHandler = function ( event ) {

			refresh_modal( event.currentTarget );
		
		};



	ui_slider = document.querySelector('article .et_pb_slider .et_pb_slides');

	if( ui_slider && !ui_slider.querySelector('.et_pb_slide_title') ) {

		ui_slider.setAttribute('data-label', document.title.match(/(.+) \|[^|]+$/[1]) );

	}


	//only grid, not single full-width members
	ui_team_members = document.querySelectorAll('article .et_pb_column:not(.et_pb_column_4_4) .et_pb_team_member');

	console.log(ui_team_members);

	if ( ui_team_members ) {

		modal = new ccul.layout.Modal({target: document.querySelector('article')});

		let resize_obs;

		if( typeof ResizeObserver !== 'undefined' ) {

			resize_obs = new ResizeObserver( entries => entries.forEach( entry => {

				entry.target.style.setProperty('--w', `${entry.target.offsetWidth}px`);

			}));

		}

		ui_team_members.forEach( element => {

			element.addEventListener('click', eventTeamMemberHandler );

			const img = element.querySelector('.et_pb_team_member_image img');

			if( resize_obs && img ) {

				resize_obs && resize_obs.observe( img );

			}

		} );

	}

});