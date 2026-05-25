plura.obj('ccul.modules.ResearchModule', function( options ) {

	"use strict";

	var ui_slider, ui_team_members, ui_team_members_modal,


		refresh_modal = function ( target, source ) {

			var title = source.find('h4').html(), text = source.find('p').clone();

			target.find('.modal-title').html( title );

			target.find('.modal-body').empty().append( text );

		},


		eventTeamMemberHandler = function ( event ) {

			refresh_modal( ui_team_members_modal, $(event.currentTarget) );

			ui_team_members_modal.modal('show');

		},


		eventModalLoadHandler = function( data ) {

			var a = $('article').append( data );

			ui_team_members_modal = a.find('.modal').modal({show: false});

		};




	//only grid, not single full-width members

	ui_slider 		= $('article .et_pb_slider .et_pb_slides');

	if( ui_slider.length && !ui_slider.find('.et_pb_slide_title').length ) {

		ui_slider.attr('data-label', document.title.match(/(.+) –/)[1]);

	}


	ui_team_members = $('article .et_pb_column:not(.et_pb_column_4_4) .et_pb_team_member');

	if (ui_team_members.length) {

		ui_team_members.click( eventTeamMemberHandler );

		$.get( CCUL_THEME_PATH + 'includes/modal.html', eventModalLoadHandler );

	}





});