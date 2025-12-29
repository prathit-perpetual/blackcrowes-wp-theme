
if(homepage==="splash" && window.location.path==="/") {

	var animation = bodymovin.loadAnimation({
	  container: document.getElementById('splash__animation'), // Required
	  path: themepath + '/assets/js/simple_logo_data.json', // Required
	  renderer: 'svg/canvas/html', // Required
	  loop: true, // Optional
	  autoplay: true, // Optional
	  name: "Hello World", // Name for future reference. Optional.
	});

	window.onresize = function() {
		lottie.resize();
	}
};

