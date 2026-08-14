<div class="modal-header text-white bg-primary rounded-top">
    <h5 class="modal-title" id="modalTitle"><i class="fa fa-gift" aria-hidden="true"></i> Result</h5>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
    <span aria-hidden="true">&times;</span>
    </button>
</div>
<div class="modal-body">
    <div class="container justify-content-center align-items-center">
    
        <div id="prize-animation" class="overlap"><lottie-player src="{{ asset('js/prize_animation.json') }}"  background="transparent"  speed="1.5"  style="height: 300px;" autoplay></lottie-player></div>
        <div id="prize" class="p-t-20 p-b-20 table-responsive">
            <img src="{{ $prize->item_image_url }}" class="mx-auto d-block m-b-30" style="max-width: 128px;">
            <table class="table table-sm text-primary">
                <thead>
                    <tr>
                    <th scope="col" class="w-70">Item Name</th>
                    <th scope="col">Voucher Code</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                    <td class="fit">{{ $prize->item_name }}</td>
                    <td class="fit"><span id="vcode">{{ $prize->voucher_code }}</span> 
                    <button type="button" class="copyToClipboard" onclick="copyToClipboard();"  data-toggle="tooltip" data-placement="top" title="Copy to Clipboard"><i class="fa fa-clone"></i></button>
                    </td>
                    </tr>
                </tbody>
            </table>
        </div>
        
    </div>    
</div>
<div class="modal-footer" aria-hidden="true">
    <a class="btn btn-primary btn-sm m-r-8" href="https://rewards.megaxus.com/" target="_blank"><i class="fa fa-gift"></i> Reedem Code</a>
    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Close</button>
</div>
<script>
    $(function () {
  
        //$('.copyToClipboard').tooltip();
        $('.copyToClipboard').click(function (e) {
            $(this).tooltip('hide')
            .attr('data-original-title', 'Text copied')
            .tooltip('show');
        });
    });
</script>