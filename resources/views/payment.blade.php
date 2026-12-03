<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <title>Payment - Daraz</title>
    <link rel="icon" type="image/png" href="{{ asset('daraz.png') }}">

</head>
@can('isBuyer')
<x-header />
<div class="row justify-content-center align-items-center mt-5 w-100">
    <div class="card" style="width: 50%;">
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="p-3 bg-light bg-opacity-10">

                <h6 class="card-title mb-3">
                    Order Summary
                </h6>

                <div class="d-flex justify-content-between mb-1 small">
                    <span>Subtotal</span>
                    <span>${{ $totalAmount }}</span>
                </div>

                <div class="d-flex justify-content-between mb-1 small">
                    <span>Shipping</span>
                    <span>${{ $shippingAmount }}</span>
                </div>

                <hr>

                <div class="d-flex justify-content-between mb-2 small">
                    <span>TOTAL</span>
                    <strong>${{$netTotal}}</strong>
                </div>
                <form action="/payment" method="POST" id="stripe-form">

                    @csrf

                    <input type="hidden" id="price" name="price" value="{{$netTotal}}">

                    <input type="hidden" id="paymentMethod" name="paymentMethod">


                    <div class="form-control" id="card-element"></div>

                    <button class="btn btn-primary w-100 mt-2" type="button" onclick="createPaymentMethod()">
                        Pay
                    </button>
                </form>

            </div>

        </div>
    </div>
</div>
<x-footer />
@endcan
<script src="https://js.stripe.com/v3/"></script>


<script type="text/javascript">
    var stripe = Stripe('{{ env("STRIPE_KEY")}}');

    var elements = stripe.elements();
    var cardElement = elements.create('card');
    cardElement.mount('#card-element');

    async function createPaymentMethod() {

        const { paymentMethod, error } =
            await stripe.createPaymentMethod({
                type: 'card',
                card: cardElement,
            });

        if (error) {
            console.error(error);
            alert(error.message);
            return;
        }

        document.getElementById('paymentMethod').value =
            paymentMethod.id;

        document.getElementById('stripe-form').submit();
    }
</script>