@props(['orderPayment'])
<div class="tab-pane fade" id="tab-actions" role="tabpanel">
    <div class="row">
        <div class="col-md-12">
            <p class="lead">Actions</p>
            <div class="table-responsive">
                <table class="table">
                   
                    <tbody>
                        <tr>
                            <th style="width: 5%">#</th>
                            <th style="width:15%">Date</th>
                            <th style="width:10%">Changed By</th>
                            <th style="width:10%">Changed To</th>
                            <th>Comment</th>
                        </tr>
                        @forelse ($orderPayment->orderStatusChanges as $key => $changes)
                            <tr>
                                <td>{{  $key + 1}}</td>
                                <td>{{ \Carbon\Carbon::parse($changes->created_at)->format('d M Y h:i A') }}</td>
                                <td>
                                    @if ($changes->user->id == Auth::id())
                                        You
                                    @else
                                        {{$changes->user->first_name . ' ' . $changes->user->last_name}}
                                    @endif
                                    </td>
                                <td><span class="badge" style="background: {{ $changes->statusMaster->color }}">
                                        {{  $changes->statusMaster->meaning ?? '-'}}</span></td>
                                <td>{{  $changes->comment ?? '--'}}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">No action has been taken yet</td>
                            </tr>
                        @endforelse
                        
                        
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>