
    <footer class="footer mt-auto py-3">
      <div class="container">
        <div class="col text-center">
            <p>©{{ date('Y') }} Megaxus Infotech. All Right Reserved. </p>
        </div>
      </div>
    </footer>


    <!--===============================================================================================-->
    <script src="{{ asset('frontend/vendor/jquery/jquery-3.2.1.min.js') }}"></script>
    <script src="{{ asset('frontend/vendor/jquery/jquery.plugin.min.js') }}"></script>
    <!--===============================================================================================-->
    <script src="{{ asset('frontend/vendor/animsition/js/animsition.min.js') }}"></script>
    <!--===============================================================================================-->
    <script src="{{ asset('frontend/vendor/bootstrap/js/popper.min.js') }}"></script>
    <script src="{{ asset('frontend/vendor/bootstrap/js/bootstrap.min.js') }}"></script>
    <!--===============================================================================================-->
    <script src="{{ asset('frontend/vendor/select2/select2.min.js') }}"></script>
    <!--===============================================================================================-->
    <script src="{{ asset('frontend/vendor/daterangepicker/moment.min.js') }}"></script>
    <script src="{{ asset('frontend/vendor/daterangepicker/daterangepicker.js') }}"></script>
    <!--===============================================================================================-->
    <script src="{{ asset('frontend/vendor/countdowntime/jquery.countdown.js') }}"></script>
    <!--===============================================================================================-->

    <script src="{{ asset('js/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('js/lottie-player.js') }}"></script>
    <script src="{{ asset('frontend/js/main.js')}}"></script>
        <!-- <script src='https://www.google.com/recaptcha/api.js'></script> -->
        <script async src="https://www.google.com/recaptcha/api.js?render={{ env('NOCAPTCHA_SITEKEY')}}"></script>
    
                    <script>

        $(function () {
          
          $.ajaxSetup({
           headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
           }
          });
          
          $('#info').click(function (e) {
            e.preventDefault();
              
              
              $('#modal-info').modal('show');
              
          });

          $('#showprizes').click(function (e) {
            e.preventDefault();
              
              $.ajax({
                url: "{{ route('showprizes') }}",
                type: "GET",
                dataType: 'json',
                success: function (data) {
                  //prizeslistModal
                    //console.log(data);
                    $('#modal .modal-content').html(data.html);
                    $('#modal').modal('show');
                    
                },
                error: function (data) {
                    console.log('Error:', data);
                } 
            });
          });

          //setTimeout(function() {
            $('#spin').click(function (e) {
              e.preventDefault();
              if(!$("#spin").hasClass('disabled')){
                $("#spin").addClass('disabled')
              }
              
              grecaptcha.ready(function () {
                grecaptcha.execute('{{ env('NOCAPTCHA_SITEKEY')}}', { action: 'spin' }).then(function (token) {
                  //var recaptchaResponse = document.getElementById('recaptchaResponse');
                  //recaptchaResponse.value = token;

                  $.ajax({
                    url: "{{ route('spin') }}",
                    type: "POST",
                    data: {recaptcha_response: token},
                    dataType: 'json',
                    beforeSend: function () {
                        setTimeout(Math.floor(Math.random() * 4000) + 2000);
                    },
                    success: function (data) {
                
                        $('#modal .modal-content').html(data.html);
                        setTimeout(Math.floor(Math.random() * 4000) + 2000);
                        $('#modal').modal('show');
                        
                        //$('#prize').fadeOut( 'fast' );
                        $('#prize-animation').delay( 2400 ).fadeOut( 'fast' );
                        $('#prize').delay( 2400 ).fadeIn( 'fast' );
                        $('#point').load(document.URL +  ' #point');
                        
                        //if( data.i <= 1 || data.r < 10){
                        if( data.r < 10){
                          if(!$("#spin").hasClass('disabled')){
                            $("#spin").addClass('disabled');
                          }
                          $('#spin').attr('aria-disabled','true')
                        } else {
                          if($("#spin").hasClass('disabled')){
                            $("#spin").removeClass('disabled')
                          }
                          $('#spin').attr('aria-disabled','false')
                        }
                        
                        
                    },
                    error: function (data) {
                        console.log('Error:', data);
                    }
                });
            
            });
                });
            
            $('#modal').on('hide.bs.modal', function (e) {
              $('#modal .modal-content').html('');
              $('#modal').hide();
            })

            
            
            

            

        //     setTimeout(function () {
        //     $('#modal').modal('hide');
        // }, 5000);
          });
          //},5000);

       

          $('[data-toggle="tooltip"]').tooltip();
          $('[data-toggle="popover"]').popover({
            html: true
          });
            $('.popover-dismiss').popover({
            trigger: 'focus'
            });  
        });

        
        function copyToClipboard(){
          
          var temp = $("<input>");
          $("#prize").append(temp);
          temp.val($('#vcode').text()).select();
          document.execCommand("copy");
          temp.remove();
          
        }
      //});
  </script>
</body>

</html>
