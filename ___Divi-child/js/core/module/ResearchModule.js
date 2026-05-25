plura.obj('ccul.modules.ResearchModule', function( options ) {

	"use strict";

	var ui_modal,


		refresh_modal = function ( target, source ) {

			var title = source.find('h4').html(), text = source.find('p').clone();

			target.find('.modal-title').html( title );

			target.find('.modal-body').empty().append( text );

		},


		eventTeamMemberHandler = function ( event ) {

			refresh_modal( ui_modal, $(event.currentTarget) );

			ui_modal.modal('show');

		},


		eventModalLoadHandler = function( data ) {

			var a = $('article').append( data );

			ui_modal = a.find('.modal').modal({show: false});

		},


		init = function () {

			//only grid, not single full-width members

			var team = $('article .et_pb_column:not(.et_pb_column_4_4) .et_pb_team_member');

			if (team.length) {

				team.click( eventTeamMemberHandler );

				$.get( CCUL_THEME_PATH + 'includes/modal.html', eventModalLoadHandler );

			}			

		};


	init();


});