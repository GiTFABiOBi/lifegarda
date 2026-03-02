
jQuery(document).ready(function($) {
    $(".child-page-content .more-link").text('SCOPRI');
    //$(".luviana-front-page-header").prepend('<div class="img-overb"></div>');

	var vw;
	$(window).on("resize", function() {
		vw = $(this).width();
	});


	var _host = location.hostname,
		_origin = document.location.origin,
		_pagina = document.location.pathname,
		_homeURL = _origin + (_host == 'localhost' ? '/lifegarda' : '');
	
		//console.log('pagina: '+_pagina, _homeURL, _host);

		switch (_pagina) {
			case '/':
			case '/lifegarda/':
				$('.box-left ul li:first-child()').addClass('active');
				break;
			case '/chi-siamo/':
			case '/lifegarda/chi-siamo/':
				$('.box-left ul li:nth-child(2)').addClass('active');
				break;
			case '/appartamenti/':
			case '/lifegarda/appartamenti/':
			case '/accommodation/':
			case '/lifegarda/accommodation/':
			case '/accommodation/appartamento-life/':
			case '/lifegarda/accommodation/appartamento-life/':
				$('.box-left ul li:nth-child(3)').addClass('active');
				break;
			case '/contatti/':
			case '/lifegarda/contatti/':
				$('.box-left ul li:last-child()').addClass('active');
				break;
		}
		
	
    //HAMBURGER MENÙ
    $(".hamburger").on("click", function() {

		var _this = $(this);
		_bodyHTML = _this.parent().parent().parent().parent().parent();


		//switch active class
        _this.toggleClass("is-active");
        

        if(_this.hasClass("is-active")){

			//se pagina con HERO
			//FRONT-PAGE => home + wp-singular  HERO
			//CASA VACANZE => wp-singular + page-id-20  HERO
			//LIFE COACH => wp-singular + page-id-358  HERO
			//LIFE LOVE & JOY => wp-singular + page-id-1029  HERO
			//CHI SIAMO => wp-singular + page-id-228  HERO
			//APPARTAMENTI => wp-singular + page-id-8
			//APPARTAMENTO LIFE => wp-singular + postid-1183
			//RISULTATI DI RICERCA => wp-singular + page-id-25:
			if( _bodyHTML.hasClass('wp-singular') && 
			   (!_bodyHTML.hasClass('home') && !_bodyHTML.hasClass('page-id-20') && !_bodyHTML.hasClass('page-id-228') && !_bodyHTML.hasClass('page-id-358') && !_bodyHTML.hasClass('page-id-1029')) ) {
				$("#site-name img").attr('src', _homeURL + '/wp-content/uploads/2026/02/logoBIANCO2-scaled.png')
			}

			$('#header').css('z-index', '10000').css('height', '100%');
			setTimeout(() => {
				$('[class*="page-id-"] .entry-title').css('display', 'none');
			}, 950);
			

			
            //mostra menu che appare da SX
            $(".box-left").css('transform', 'translateX(0%)');
            //mostra menu che appare da SX
            $(".box-right").css('transform', 'translateX(0%)');


			//Cambia colore su mobile con sfondo bianco
			if(vw <= 550) {
				//$(".hamburger.hamburger--collapse").css('border-color', '#c1b086');
				//$(".hamburger-inner, .hamburger-inner::after, .hamburger-inner::before").css('background-color', '#c1b086 !important');//NON FUNZIONA!
			}
			
        } else {

			//se pagina appartamenti & single post type alloggi:
			setTimeout(() => {

				if( _bodyHTML.hasClass('wp-singular') && 
					(!_bodyHTML.hasClass('home') && !_bodyHTML.hasClass('page-id-20') && !_bodyHTML.hasClass('page-id-228') && !_bodyHTML.hasClass('page-id-358') && !_bodyHTML.hasClass('page-id-1029')) ) {
	
						$("#site-name img").attr('src', _homeURL + '/wp-content/uploads/2026/02/logoNERO2.png')
				}

				$('#header').css('z-index', 'unset').css('height', '80px');
			}, 700);

			setTimeout(() => {
				$('#header').css('z-index', 'unset').css('height', '80px');
			}, 1000);
			setTimeout(() => {
				$('[class*="page-id-"] .entry-title').css('display', 'block');
			}, 50);
			
            //nasconde menu che appare da SX
            $(".box-left").css('transform', 'translateX(-120%)');
            //nasconde menu che appare da SX
            $(".box-right").css('transform', 'translateX(120%)');

			//Cambia colore su mobile tornando al bianco quando il menù è chiuso
			if(vw <= 550) {
				//$(".hamburger.hamburger--collapse").css('border-color', '#fff');
		   }
        }
    });


    if(_pagina == '/') {
          // MAPPA - mapTiler.js			
	      const geojson = {
		      'type': 'FeatureCollection',
		      'features': [
			      {
				      'type': 'Feature',
				      'properties': {
					      'message': 'Foo',
					      'iconSize': [50, 50]
				      },
				      'geometry': {
					      'type': 'Point',
					      //'coordinates': [10.25253, 45.65818] //position [lng, lat] // gli ultimi 3 numeri dopo la virgola:
					      // "lng" più sono alti e più va a destra; 
					      // "lat" più sono alti più si sposta verso l'alto;
					      'coordinates': [10.60387, 45.63866]
				      }
			      },
		      ]
	      };
	
	
	       var map = new maplibregl.Map({
	 	      container: 'map', // container id
	 	      style: 'https://api.maptiler.com/maps/streets/style.json?key=R4DkpdERQJoXDqEERZ2G', // style URL
	 	      //center: [10.252200807157891, 45.658357816750275], // starting position [lng, lat]
	 	      center: [10.60387, 45.63866], // starting position [lng, lat]
	 	      zoom: 14.5 // starting zoom
	       });

	      // add markers to map
	      geojson.features.forEach((marker) => {
		      // create a DOM element for the marker
		      const el = document.createElement('div');
		      el.className = 'marker';
		      el.style.backgroundImage = `url(${_homeURL}/wp-content/uploads/2026/03/marker.png)`;
		      el.style.width = `${marker.properties.iconSize[0]}px`;
		      el.style.height = `${marker.properties.iconSize[1]}px`;



		      // add marker to map
		      new maplibregl.Marker({element: el})
                      .setLngLat(marker.geometry.coordinates)
                      .addTo(map);
	      });

          let _html = '<div class="popUp position-relative"><span class="position-absolute"><strong>LifeGarda</strong><br> Via Cavour 6 Toscolano Maderno, 25088 (BS) – Italia</span></div>';
	      $(".box-mappa .marker").append(_html);

	}
});