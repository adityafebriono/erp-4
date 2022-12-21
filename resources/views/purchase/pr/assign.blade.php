
@section('content')
    <form action="{{ route('purchasing.pr.assign') }}" method="POST">
        @csrf
        <input type="hidden" name="id" value="{{ $pr->id }}">
        <div class="form-group row">
            <label class="col-4">Purchaser</label>
            <div class="col-8">
                {!! Form::select('user_id', $purchaser, $pr->assigned_id, ['class' => 'form-control select2','required' => 'required']) !!}
            </div>
        </div>
        <div class="form-group row">
            <label class="col-4">Tipe PO</label>
            <div class="col-8">
                {!! Form::select('type', $type, $pr->PurchaseRequest->type, ['class' => 'form-control select2']) !!}
            </div>
        </div>
        <hr>
        <div class="form-group">
            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-danger">Submit</button>
        </div>
    </form>
@endsection