
    <footer class="footer">
      <div class="container">
        <div class="row">
            <div class="col text-center">
                <!-- <img class="img-fluid" src="{{ asset('frontend/images/footer.png') }}" /> -->
                <p>©{{ date('Y') }} Megaxus Infotech. All Right Reserved.</p>
            </div>
        </div>
        
      </div>
    </footer>


    <div id="dropDownSelect1"></div>

    <!--===============================================================================================-->
    <script src="{{ asset('frontend/vendor/jquery/jquery-3.2.1.min.js') }}"></script>
    <!--===============================================================================================-->
    <script src="{{ asset('frontend/vendor/animsition/js/animsition.min.js') }}"></script>
    <!--===============================================================================================-->
    <script src="{{ asset('frontend/vendor/bootstrap/js/popper.js') }}"></script>
    <script src="{{ asset('frontend/vendor/bootstrap/js/bootstrap.min.js') }}"></script>
    <!--===============================================================================================-->
    <script src="{{ asset('frontend/vendor/select2/select2.min.js') }}"></script>
    <!--===============================================================================================-->
    <script src="{{ asset('frontend/vendor/daterangepicker/moment.min.js') }}"></script>
    <script src="{{ asset('frontend/vendor/daterangepicker/daterangepicker.js') }}"></script>
    <!--===============================================================================================-->
    <script src="{{ asset('frontend/vendor/countdowntime/countdowntime.js') }}"></script>
    <!--===============================================================================================-->

    <script src="{{ asset('js/sweetalert2.min.js') }}"></script>

    <script src="{{ asset('frontend/js/main.js')}}"></script>
        <script src='https://www.google.com/recaptcha/api.js'></script>
    <script>
      $(document).ready(function(){
        $('.alert-danger').fadeIn().delay(3600).fadeOut();
        $('.alert-danger').on('click', function(){
            $(this).hide();
        })
        $(document).on('submit', 'form', function() {
                $('#btn_save').attr('disabled', 'disabled');
            });
        
            $('body').on('click', '#btn_save', function (event) {

event.preventDefault();
var id = $(this).data('id');
$.get('spin', function (data) {
     $('#userCrudModal').html("Edit category");
     $('#submit').val("Edit category");
     $('#practice_modal').modal('show');
     $('#color_id').val("#ff0000");
     $('#name').val("red"");
 })
});

      });
  </script>
</body>

</html>