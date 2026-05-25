plura.obj('ccul.layout.Modal', function( {data, target  = document.querySelector('body')} ) {

	let core, _this = this;

		show = function( data ){

			Object.keys( data ).forEach( key => {

				let target = core.querySelector(`.modal-${key}`);				

				while( target.firstChild ) {

					target.removeChild( target.firstChild );

				}

				if (typeof data[key] === 'string') {

					target.textContent = data[key];

				} else {

					data[key].forEach( element => target.appendChild( element ) );

				}
				

			});


			$( core ).modal('show');

		},


		eventModalLoadHandler = function( text ) {

			target.insertAdjacentHTML('beforeend', text );

			core = target.querySelector('.modal');

			if( data ) {

				show( data );

			}

		};


	_this.show = show;


	fetch(`${CCUL_THEME_PATH}includes/modal.html`)

	.then( response => response.text() )

	.then( eventModalLoadHandler );

});