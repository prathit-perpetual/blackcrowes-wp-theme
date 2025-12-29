
$('.album__track__play').on('click', function(event) {
	var target = event.currentTarget;
	console.log(target.dataset.link);
});

$('.album__track__lyrics__button').on('click', function(event) {

	var closed = $($(event.currentTarget).parent().next('.album__track__lyrics')).css('height') === '0px';
	var target = $($(event.currentTarget).parent().next('.album__track__lyrics')[0]);
	var height = target.find('pre').outerHeight();

	$('.album__track__lyrics').css('height', 0);

	if(closed) {
		target.css('height', height);
	}
});

