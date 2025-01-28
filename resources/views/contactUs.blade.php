<x-layout>

    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif
                <h1 class="text-center my-5">Contattaci!</h1>
            </div>
        </div>
    </div>


    <div class="container">
        <div class="row">
            <div class="col-12">
                <form method="POST" action="{{route('contactSubmit')}}">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label">Nome e Cognome</label>
                        <input name="name" type="text" class="form-control" id="name"
                            placeholder="Mario Rossi">
                    </div>
                    <div class="mb-3">
                        <label for="mail" class="form-label">Email</label>
                        <input name="mail" type="email" class="form-control" id="mail"
                            placeholder="mario.rossi@mail.it">
                    </div>
                    <div class="mb-3">
                        <label for="message" class="form-label">Richiesta</label>
                        <textarea name="message" type="text" class="form-control textArea" id="message" placeholder="Scrivici qualcosa..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>
            </div>
        </div>
    </div>

</x-layout>
