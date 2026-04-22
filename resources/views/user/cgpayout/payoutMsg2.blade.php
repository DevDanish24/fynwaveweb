@extends('user/include.layout')

@section('content')

<div class="modal fade show" id="statusModal" tabindex="-1" aria-labelledby="statusModalLabel" aria-hidden="true" style="display:block; background: rgba(0,0,0,0.5);">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content text-center">
            <div class="modal-body">
                @if($status === 'success')
                    <img src="https://cdn-icons-png.flaticon.com/512/5610/5610944.png" alt="Success" width="80">
                    <h5 class="mt-2 text-success">{{ $message }}</h5>
                @else
                    <img src="https://media.istockphoto.com/id/1904567040/vector/red-cross-wrong-icon.jpg?s=612x612&w=0&k=20&c=gmkYwAWonQIwrqd1J4C-z2eV11CRyvpr5XyspjaG2KQ=" alt="Failed" width="80">
                    <h5 class="mt-2 text-dark">{{ $message }}</h5>
                @endif
            </div>
            <div class="modal-footer justify-content-center">
                <a href="{{ route('usercg.verifyForm') }}" class="btn btn-secondary btn-sm">Close</a>
            </div>
        </div>
    </div>
</div>

@endsection
