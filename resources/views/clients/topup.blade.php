@extends('layouts.app')
@section('content')
    <div class="col- 12 col-md-12 p-3 p-md-5"></div>
    <div class="content-header">
        <div class="container lead">
            <h1 class="text-center m-3 text-dark">Top up</h1>
            @if (session('created'))
                <div class="row">
                    <div class="col-12">
                        <div class="alert alert-success"> Success topup</div>
                    </div>
                </div>
            @endif
        </div>
    </div>
    <div class="content">
        <div class="container lead">
            <div class="row">

                <div class="col- 12 col-md-12 p-3 p-md-5">
                    <form method="post" action="{{ route('clients.storeTopup') }}">
                        <div class="card-body">
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    @foreach ($errors->all() as $error)
                                        - {{ $error }} <br>
                                    @endforeach
                                </div>
                            @endif
                            <div class="form-group row">
                                <label for="topup"
                                    class="col-md-4 col-form-label
                                text-md-right">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="2em" height="2em" fill="currentColor"
                                        class="bi bi-journal-arrow-up" viewBox="0 0 16 16">
                                        <path fill-rule="evenodd"
                                            d="M8 11a.5.5 0 0 0 .5-.5V6.707l1.146 1.147a.5.5 0 0 0 .708-.708l-2-2a.5.5 0 0 0-.708 0l-2 2a.5.5 0 1 0 .708.708L7.5 6.707V10.5a.5.5 0 0 0 .5.5z" />
                                        <path
                                            d="M3 0h10a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2v-1h1v1a1 1 0 0 0 1 1h10a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1H3a1 1 0 0 0-1 1v1H1V2a2 2 0 0 1 2-2z" />
                                        <path
                                            d="M1 5v-.5a.5.5 0 0 1 1 0V5h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1H1zm0 3v-.5a.5.5 0 0 1 1 0V8h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1H1zm0 3v-.5a.5.5 0 0 1 1 0v.5h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1H1z" />
                                    </svg>

                                </label>
                                <input type="number" class="form-control col-md-6" value="{{ old('topup') }}" name="topup"
                                    placeholder="topup" required>
                                <input type="hidden" value="{{ $client->rfc }}" class="form-control col-md-6" name="rfc">
                            </div>


                            @csrf
                            <div class="form-group row mb-0">
                                <div class="col-md-6 offset-md-4">
                                    <button onclick="return confirm('Are Sure to save ?');" type="submit"
                                        class="btn btn-dark btn-block btn-lg">Save </button>
                                </div>
                            </div>

                    </form>
                </div>
            </div>
        </div>
    </div>


@endsection

@section('script')
    <script type="text/javascript">
        $(document).ready(function() {
            const modalPassword = $('#modalPassword');
            modalPassword.on('shown.bs.modal', function() {
                setTimeout(function() {
                    $('#password').focus();
                }, 100);
            });
        });
    </script>
@endsection
