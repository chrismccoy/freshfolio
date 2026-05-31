/**
 * Contact wizard
 */
( function () {
	'use strict';

	var root = document.querySelector( '[data-wizard]' );
	if ( ! root ) {
		return;
	}

	root.classList.add( 'is-js' );

	var form        = root.querySelector( 'form' );
	var steps       = root.querySelectorAll( '.wizard-step' );
	var numberedSteps = root.querySelectorAll( '.wizard-step:not(.wizard-success-wrap)' );
	var totalSteps  = numberedSteps.length;
	var dots        = root.querySelectorAll( '[data-step-dot]' );
	var lines       = root.querySelectorAll( '[data-step-line]' );
	var labels      = root.querySelectorAll( '.wizard-stepper-labels span' );
	var slider      = root.querySelector( '[data-budget-slider]' );
	var budgetView  = root.querySelector( '[data-budget-display]' );
	var timelineBtns = root.querySelectorAll( '.timeline-pill' );
	var timelineHidden = root.querySelector( '[data-timeline-value]' );
	var serviceInputs  = root.querySelectorAll( '.service-input' );

	var currentStep = 1;

	function showStep( target ) {
		if ( target < 1 || target > totalSteps ) {
			return;
		}

		for ( var i = 0; i < steps.length; i++ ) {
			steps[ i ].classList.toggle( 'is-active', Number( steps[ i ].dataset.step ) === target );
		}

		for ( var j = 0; j < dots.length; j++ ) {
			var dot     = dots[ j ];
			var dotStep = Number( dot.dataset.stepDot );
			dot.classList.remove( 'active', 'completed', 'inactive' );

			if ( dotStep < target ) {
				dot.classList.add( 'completed' );
				dot.innerHTML = '<i class="fa-solid fa-check" style="font-size:12px;"></i>';
			} else if ( dotStep === target ) {
				dot.classList.add( 'active' );
				dot.textContent = dotStep;
			} else {
				dot.classList.add( 'inactive' );
				dot.textContent = dotStep;
			}
		}

		for ( var k = 0; k < lines.length; k++ ) {
			var line     = lines[ k ];
			var lineStep = Number( line.dataset.stepLine );
			line.classList.toggle( 'completed', lineStep < target );
		}

		for ( var m = 0; m < labels.length; m++ ) {
			labels[ m ].classList.toggle( 'is-current', m + 1 === target );
		}

		currentStep = target;

		if ( target === totalSteps ) {
			renderReview();
		}

		scrollToFormTop();
	}

	function scrollToFormTop() {
		var rect = root.getBoundingClientRect();
		var top  = rect.top + window.pageYOffset - 24;
		window.scrollTo( { top: Math.max( 0, top ), behavior: 'smooth' } );
	}

	// Step nav buttons
	root.addEventListener( 'click', function ( e ) {
		var nextBtn = e.target.closest( '[data-next]' );
		var prevBtn = e.target.closest( '[data-prev]' );

		if ( nextBtn ) {
			if ( ! validateStep( currentStep ) ) {
				return;
			}
			showStep( Number( nextBtn.dataset.next ) );
			return;
		}
		if ( prevBtn ) {
			showStep( Number( prevBtn.dataset.prev ) );
		}
	} );

	function validateStep( step ) {
		var required = root.querySelectorAll( '.wizard-step[data-step="' + step + '"] [required]' );
		var ok = true;
		for ( var i = 0; i < required.length; i++ ) {
			var field = required[ i ];
			if ( ! field.checkValidity() ) {
				field.reportValidity();
				field.focus();
				ok = false;
				break;
			}
		}
		return ok;
	}

	// Budget slider
	function formatBudget( raw ) {
		var num = parseInt( raw, 10 );
		if ( isNaN( num ) ) {
			return '';
		}
		var prefix = ( slider && slider.dataset.budgetPrefix ) ? slider.dataset.budgetPrefix : '$';
		var max    = slider ? parseInt( slider.max, 10 ) : 50000;
		return num >= max ? prefix + max.toLocaleString() + '+' : prefix + num.toLocaleString();
	}

	function updateSliderFill( slider ) {
		var min = parseInt( slider.min, 10 );
		var max = parseInt( slider.max, 10 );
		var num = parseInt( slider.value, 10 );
		var pct = ( ( num - min ) / ( max - min ) ) * 100;
		slider.style.background =
			'linear-gradient(to right, var(--accent, #0071e3) 0%, var(--accent, #0071e3) ' + pct + '%, rgba(0,0,0,0.07) ' + pct + '%, rgba(0,0,0,0.07) 100%)';
	}

	if ( slider ) {
		slider.addEventListener( 'input', function () {
			budgetView.textContent = formatBudget( slider.value );
			updateSliderFill( slider );
		} );
		updateSliderFill( slider );
	}

	// Timeline pills
	for ( var t = 0; t < timelineBtns.length; t++ ) {
		timelineBtns[ t ].addEventListener( 'click', function ( e ) {
			var btn = e.currentTarget;
			for ( var i = 0; i < timelineBtns.length; i++ ) {
				timelineBtns[ i ].classList.remove( 'selected' );
			}
			btn.classList.add( 'selected' );
			if ( timelineHidden ) {
				timelineHidden.value = btn.dataset.timeline || '';
			}
		} );
	}

	function selectedServices() {
		var out = [];
		for ( var i = 0; i < serviceInputs.length; i++ ) {
			if ( serviceInputs[ i ].checked ) {
				var card = serviceInputs[ i ].closest( '.service-card' );
				out.push( {
					value: serviceInputs[ i ].value,
					label: serviceInputs[ i ].dataset.label || serviceInputs[ i ].value,
					tone:  card ? ( card.dataset.tone || 'blue' ) : 'blue',
				} );
			}
		}
		return out;
	}

	function selectedTimelineLabel() {
		var selected = root.querySelector( '.timeline-pill.selected' );
		return selected ? ( selected.dataset.label || selected.textContent.trim() ) : '';
	}

	function renderReview() {
		var svcEl = root.querySelector( '[data-review="services"]' );
		var bdgEl = root.querySelector( '[data-review="budget"]' );
		var tlEl  = root.querySelector( '[data-review="timeline"]' );
		var nmEl  = root.querySelector( '[data-review="name"]' );
		var emEl  = root.querySelector( '[data-review="email"]' );
		var dsEl  = root.querySelector( '[data-review="description"]' );

		var svcs = selectedServices();
		if ( svcEl ) {
			while ( svcEl.firstChild ) {
				svcEl.removeChild( svcEl.firstChild );
			}
			if ( svcs.length === 0 ) {
				var empty = document.createElement( 'span' );
				empty.className = 'review-empty';
				empty.textContent = 'None selected';
				svcEl.appendChild( empty );
			} else {
				svcs.forEach( function ( s ) {
					var pill = document.createElement( 'span' );
					pill.className = 'review-services-pill';
					pill.dataset.tone = s.tone;
					pill.textContent = s.label;
					svcEl.appendChild( pill );
				} );
			}
		}

		if ( bdgEl && slider ) {
			bdgEl.textContent = formatBudget( slider.value );
		}

		if ( tlEl ) {
			tlEl.textContent = selectedTimelineLabel() || '-';
		}

		var first = ( form.querySelector( '[name="first_name"]' ) || {} ).value || '';
		var last  = ( form.querySelector( '[name="last_name"]'  ) || {} ).value || '';
		var email = ( form.querySelector( '[name="email"]'      ) || {} ).value || '';
		var fullName = ( first + ' ' + last ).trim();

		if ( nmEl ) { nmEl.textContent = fullName || '-'; }
		if ( emEl ) { emEl.textContent = email || '-'; }

		var desc = ( form.querySelector( '[name="message"]' ) || {} ).value || '';
		if ( dsEl ) {
			while ( dsEl.firstChild ) {
				dsEl.removeChild( dsEl.firstChild );
			}
			if ( desc.trim() === '' ) {
				var dEmpty = document.createElement( 'span' );
				dEmpty.className = 'review-empty';
				dEmpty.textContent = 'No description yet...';
				dsEl.appendChild( dEmpty );
			} else {
				dsEl.textContent = desc;
			}
		}

		// Tech preference row
		var techRow = root.querySelector( '[data-review-row="tech"]' );
		var techEl  = root.querySelector( '[data-review="tech"]' );
		var techSel = form.querySelector( '[name="tech_pref"]' );
		var techLbl = techSel && techSel.selectedIndex > 0 ? techSel.options[ techSel.selectedIndex ].text : '';
		if ( techRow && techEl ) {
			if ( techLbl ) {
				techEl.textContent = techLbl;
				techRow.removeAttribute( 'hidden' );
			} else {
				techRow.setAttribute( 'hidden', '' );
			}
		}

		// Reference sites row - render comma-separated URLs as clickable links.
		var refRow  = root.querySelector( '[data-review-row="references"]' );
		var refEl   = root.querySelector( '[data-review="references"]' );
		var refsRaw = ( form.querySelector( '[name="references"]' ) || {} ).value || '';
		if ( refRow && refEl ) {
			var urls = refsRaw.split( ',' )
				.map( function ( s ) { return s.trim(); } )
				.filter( function ( s ) { return s.length > 0; } );

			while ( refEl.firstChild ) {
				refEl.removeChild( refEl.firstChild );
			}

			if ( urls.length === 0 ) {
				refRow.setAttribute( 'hidden', '' );
			} else {
				urls.forEach( function ( url, idx ) {
					var safe = /^https?:\/\//i.test( url );
					var node;
					if ( safe ) {
						node = document.createElement( 'a' );
						node.href = url;
						node.target = '_blank';
						node.rel = 'noopener noreferrer';
						node.textContent = url;
					} else {
						node = document.createElement( 'span' );
						node.textContent = url;
					}
					refEl.appendChild( node );
					if ( idx < urls.length - 1 ) {
						refEl.appendChild( document.createTextNode( ', ' ) );
					}
				} );
				refRow.removeAttribute( 'hidden' );
			}
		}
	}

	var contactConfig = window.freshfolioContact || null;
	var submitBtn     = form.querySelector( '.wizard-submit' );
	var origSubmitTxt = submitBtn ? submitBtn.innerHTML : '';
	var successWrap   = root.querySelector( '.wizard-success-wrap' );
	var stepper       = root.querySelector( '.wizard-stepper' );

	function aggregateFields() {
		var first   = ( form.querySelector( '[name="first_name"]' ) || {} ).value || '';
		var last    = ( form.querySelector( '[name="last_name"]'  ) || {} ).value || '';
		var phone   = ( form.querySelector( '[name="phone"]'      ) || {} ).value || '';
		var website = ( form.querySelector( '[name="website"]'    ) || {} ).value || '';
		var tech    = form.querySelector( '[name="tech_pref"]' );
		var techLbl = tech && tech.selectedIndex > 0 ? tech.options[ tech.selectedIndex ].text : '';
		var refs    = ( form.querySelector( '[name="references"]' ) || {} ).value || '';
		var referral = form.querySelector( '[name="referral"]' );
		var refLbl  = referral && referral.selectedIndex > 0 ? referral.options[ referral.selectedIndex ].text : '';
		var msgEl   = form.querySelector( '[name="message"]' );
		var origMsg = msgEl ? msgEl.value : '';

		var nameField = form.querySelector( '[data-agg="name"]' );
		if ( nameField ) {
			nameField.value = ( first + ' ' + last ).trim();
		}

		var ptField = form.querySelector( '[data-agg="project_type"]' );
		if ( ptField ) {
			ptField.value = selectedServices().map( function ( s ) { return s.label; } ).join( ', ' );
		}

		var bdgField = form.querySelector( '[data-agg="budget"]' );
		if ( bdgField && slider ) {
			bdgField.value = formatBudget( slider.value );
		}

		var timelineLbl = selectedTimelineLabel();
		var extras = [];
		if ( timelineLbl ) { extras.push( '- Timeline: ' + timelineLbl ); }
		if ( techLbl )     { extras.push( '- Tech preference: ' + techLbl ); }
		if ( refs )        { extras.push( '- References: ' + refs ); }
		if ( phone )       { extras.push( '- Phone: ' + phone ); }
		if ( website )     { extras.push( '- Website: ' + website ); }
		if ( refLbl )      { extras.push( '- Found via: ' + refLbl ); }

		if ( msgEl && extras.length ) {
			msgEl.value = origMsg + '\n\n- Additional details -\n' + extras.join( '\n' );
		}
	}

	function setBusy( busy ) {
		if ( ! submitBtn ) {
			return;
		}
		submitBtn.disabled = busy;
		if ( busy ) {
			submitBtn.textContent = '';
			var spinner = document.createElement( 'i' );
			spinner.className = 'fa-solid fa-circle-notch fa-spin';
			spinner.style.fontSize = '14px';
			submitBtn.appendChild( spinner );
			submitBtn.appendChild( document.createTextNode( ' ' + ( ( contactConfig && contactConfig.i18n && contactConfig.i18n.sending ) || 'Sending...' ) ) );
		} else {
			submitBtn.innerHTML = origSubmitTxt;
		}
	}

	function ensureBanner() {
		var activeCard = root.querySelector( '.wizard-step.is-active .wizard-card' );
		if ( ! activeCard ) {
			return null;
		}
		var banner = activeCard.querySelector( '[data-wizard-notice]' );
		if ( banner ) {
			return banner;
		}
		banner = document.createElement( 'p' );
		banner.setAttribute( 'data-wizard-notice', '' );
		banner.setAttribute( 'role', 'status' );
		var heading = activeCard.querySelector( 'h2' );
		if ( heading && heading.nextSibling ) {
			activeCard.insertBefore( banner, heading.nextSibling );
		} else {
			activeCard.insertBefore( banner, activeCard.firstChild );
		}
		return banner;
	}

	function showBanner( success, message ) {
		var banner = ensureBanner();
		if ( ! banner ) {
			return;
		}
		banner.textContent = message;
		banner.className = 'pill contact-notice ' + ( success ? 'pill-green' : 'pill-red' );
	}

	function showSuccess( message ) {
		// Hide all numbered steps + stepper, reveal success card.
		for ( var i = 0; i < steps.length; i++ ) {
			steps[ i ].classList.remove( 'is-active' );
			if ( steps[ i ] !== successWrap ) {
				steps[ i ].setAttribute( 'hidden', '' );
			}
		}
		if ( stepper ) {
			stepper.setAttribute( 'hidden', '' );
		}
		if ( successWrap ) {
			successWrap.removeAttribute( 'hidden' );
			successWrap.classList.add( 'is-active' );
			var msgEl = successWrap.querySelector( '[data-success-message]' );
			if ( msgEl && message ) {
				msgEl.textContent = message;
			}
		}

		// Hide sidebar + FAQ + collapse grid to single column.
		var layout  = document.querySelector( '.contact-layout--wizard' );
		var sidebar = document.querySelector( '.wizard-sidebar' );
		var faqWrap = document.querySelector( '.wizard-faq-wrap' );
		if ( layout )  { layout.classList.add( 'is-success' ); }
		if ( sidebar ) { sidebar.setAttribute( 'hidden', '' ); }
		if ( faqWrap ) { faqWrap.setAttribute( 'hidden', '' ); }

		scrollToFormTop();
	}

	form.addEventListener( 'submit', function ( e ) {
		e.preventDefault();
		aggregateFields();

		// No REST config -> fall back to native POST.
		if ( ! contactConfig || ! contactConfig.restUrl ) {
			setBusy( true );
			form.submit();
			return;
		}

		var payload = {};
		new FormData( form ).forEach( function ( value, key ) {
			if ( key === 'freshfolio_contact_nonce' || key === 'action' || key === 'budget_raw' ) {
				return;
			}
			if ( key === 'services[]' ) {
				return; // already aggregated into project_type
			}
			payload[ key ] = value;
		} );
		var consent = form.querySelector( '[name="consent"]' );
		payload.consent = consent && consent.checked ? '1' : '';

		setBusy( true );

		fetch( contactConfig.restUrl, {
			method: 'POST',
			credentials: 'same-origin',
			headers: {
				'Content-Type': 'application/json',
				'Accept': 'application/json',
				'X-WP-Nonce': ( contactConfig && contactConfig.nonce ) || '',
			},
			body: JSON.stringify( payload ),
		} )
			.then( function ( res ) {
				return res.json().then( function ( body ) { return { ok: res.ok, body: body }; } );
			} )
			.then( function ( result ) {
				var body = result.body || {};
				var success = !! ( result.ok && body.success );
				var message =
					( body.data && body.data.message ) ||
					( body.error && body.error.message ) ||
					( ( contactConfig.i18n && contactConfig.i18n.network ) || 'Network error. Try again.' );

				if ( success ) {
					showSuccess( message );
				} else {
					showBanner( false, message );
				}
			} )
			.catch( function () {
				showBanner( false, ( contactConfig.i18n && contactConfig.i18n.network ) || 'Network error. Try again.' );
			} )
			.finally( function () {
				setBusy( false );
			} );
	} );

	var params = new URLSearchParams( window.location.search );
	if ( params.get( 'freshfolio_contact' ) === 'sent' ) {
		scrollToFormTop();
	}
} )();
