<?PHP
	include(dirname(dirname(__FILE__))."/v_sam_main.php");
?>

<?php
	$sun =array();
	$i=0;
	foreach ($rs_umuser->result() as $key ) {
		$sun[$i] = $key->UsName;
		$i++;
	}
	//echo $rs_umuser->UsName;
?>
<html>
<body>
			<form action="" class="form-horizontal row-border">
				<div class="form-group">
					<label class="col-sm-2 control-label">Autocomplete</label>
					<div class="col-sm-8">
						<input type="text" class="form-control typeahead example-countries" data-num="0" placeholder="Enter name of a country...">
					</div>
				</div>
			</form>

</body>
</html>

<script type="text/javascript" src="<?php echo base_url();?>assets/plugins/form-typeahead/typeahead.bundle.min.js"></script>
<script>
var substringMatcher = function(strs) {
  return function findMatches(q, cb) {
	var matches, substrRegex;

	// an array that will be populated with substring matches
	matches = [];

	// regex used to determine if a string contains the substring `q`
	substrRegex = new RegExp(q, 'i');

	// iterate through the pool of strings and for any string that
	// contains the substring `q`, add it to the `matches` array
	$.each(strs, function(i, str) {
	  if (substrRegex.test(str)) {
		// the typeahead jQuery plugin expects suggestions to a
		// JavaScript object, refer to typeahead docs for more info
		matches.push({ value: str });
	  }
	});

	cb(matches);
  };
};
var i =0;
$(document).ready(function(){
	var result = [];
	result[0] = ['1'];
	<?php for($j=0;$j<$i;$j++){ ?>
	result[0].push("<?php echo $sun[$j]; ?>");
	<?php }?>

	$('.example-countries').each(function(index,val){
		$(this).typeahead({
		  hint: true,
		  highlight: true,
		  minLength: 1
		},
		{
		  name: 'states',
		  displayKey: 'value',
		  source: substringMatcher(result[index])
		});
	});

});
</script>
