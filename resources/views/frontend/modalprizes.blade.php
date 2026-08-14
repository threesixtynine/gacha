<div class="modal-header text-white bg-primary rounded-top">
    <h5 class="modal-title" id="modalTitle"><i class="fa fa-gift" aria-hidden="true"></i> Daftar Hadiah</h5>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
    <span aria-hidden="true">&times;</span>
    </button>
</div>
<div class="modal-body">
    <div class="container justify-content-center">
        <ul class="list-group">
        @foreach($prizeslist as $prize)

            <!-- <li class="list-group-item prize-item d-flex justify-content-between align-items-center overflow {{ $prize->item_count==0 ? 'disabled' : '' }}">
                
                
                {{ $prize->item_name}}
                @if($prize->item_count==0)
                <h4 class='corner corner-red'>Sold Out</h4>
                @endif
                <img class="img-prize img-fluid" src="{{ $prize->item_image_url }}" style="max-height: 48px;" />
            </li> -->

            <li class="list-group-item prize-item d-flex justify-content-between align-items-center overflow">
                
                
                {{ $prize->item_name}}
                <img class="img-prize img-fluid" src="{{ $prize->item_image_url }}" style="max-height: 48px;" />
            </li>

        @endforeach
    </ul>
    </div>    
</div>
<div class="modal-footer">
    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Close</button>
</div>