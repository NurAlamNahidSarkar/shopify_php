@extends('admin.master')

@section('title')
    Edit Detail Info
@endsection

@section('body')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Edit Order</h4>
                    <p class="text-center text-success">{{Session::get(('message'))}}</p>
                    <form action="{{route('admin.order-update', ['id' => $order->id])}}" method="POST">
                        @csrf
                        <div class="row mb-3">
                            <label class="col-md-3">Order Total</label>
                            <div class="col-md-9">
                                <input type="text" value="{{$order->order_total}}" readonly class="form-control"/>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label class="col-md-3">Payment Amount</label>
                            <div class="col-md-9">
                                <input type="text" value="{{$order->order_total}}" readonly class="form-control" name="payment_amount"/>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label class="col-md-3">Order Status</label>
                            <div class="col-md-9">
                                <select name="order_status" required class="form-control">
                                    <option value="" disabled selected> -- Select Order Status -- </option>
                                    <option value="Pending" {{$order->order_status == 'Pending' ? 'selected' : ''}}> Pending </option>
                                    <option value="Processing" {{$order->order_status == 'Processing' ? 'selected' : ''}}> Processing </option>
                                    <option value="Complete" {{$order->order_status == 'Complete' ? 'selected' : ''}}> Complete </option>
                                    <option value="Cancel" {{$order->order_status == 'Cancel' ? 'selected' : ''}}> Cancel </option>
                                </select>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label class="col-md-3"></label>
                            <div class="col-md-9">
                                <input type="submit" class="btn btn-outline-success px-5" value="Update Order Status"/>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div> <!-- end col -->
    </div> <!-- end row -->
@endsection
