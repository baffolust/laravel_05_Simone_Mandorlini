<x-layout>

    <div class="row justify-content-center align-items-center custom-title-review-size mt-5">
        <div class="col-12 text-center px-0 mt-md-5 mx-0">
            <h1 class="h1-custom-text-title py-0 my-0">Dì la tua</h1>
        </div>

        <div class="col-10 col-md-5 box-form-custom text-color-1">
            <form method="POST" action=" {{route('submit.review')}} ">
                @csrf

                <div class="mb-3">
                    <label for="username" class="form-label">Full Name</label>
                    <input type="text" class="form-control" id="username" name="name">
                </div>
                <div class="mb-3">
                    <label for="useremail" class="form-label">Email address</label>
                    <input type="email" class="form-control" id="useremail" name="email">
                </div>

                <div class="mb-3">
                    <label for="usermessage" class="form-label">Inserisci la tua recensione</label>
                    <textarea type="text" class="form-control" id="usermessage" rows="10" name="message"></textarea>
                </div>

                <div class="d-flex justify-content-center">
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>
            </form>
        </div>
    </div>




</x-layout>
