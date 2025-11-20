$(function(){
  $('#regForm').on('submit', function(e){
    e.preventDefault();
    var $btn = $('#submitBtn');
    $btn.prop('disabled', true).text('Submitting...');
    $.ajax({
      url: $(this).attr('action'),
      method: 'POST',
      data: $(this).serialize(),
      dataType: 'html',
      success: function(response){
        $('#result').html(response);
      },
      error: function(xhr){
        $('#result').html('<div class="card"><strong>Error:</strong> Could not submit form. Server returned status '+xhr.status+'</div>');
      },
      complete: function(){ $btn.prop('disabled', false).text('Submit Application'); }
    });
  });
});
