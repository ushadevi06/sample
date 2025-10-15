@extends('layouts.admin')

@section('title', 'Edit Job Card')
@section('page-title', 'Edit Job Card Entry')
@section('page-description', 'Update an existing job card entry')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="card-gradient rounded-2xl shadow-lg border border-gray-100 p-8">
        <form action="{{ route('job-card.update', $jobCard->id) }}" method="POST" id="job-card-form">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-3 gap-6 mb-8">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Job Card Number <span class="text-red-500">*</span></label>
                    <input type="text" name="jc_number" value="{{ $jobCard->jc_number }}" readonly class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-100">
                </div>

                <div>
                    <label for="sales_order_id" class="block text-sm font-medium text-gray-700 mb-2">Sales Order <span class="text-red-500">*</span></label>
                    <select id="sales_order_id" name="sales_order_id" class="w-full px-4 py-3 border border-gray-300 rounded-lg" required>
                        <option value="">Select Sales Order</option>
                        @foreach($salesOrders as $so)
                            <option value="{{ $so->id }}" {{ $jobCard->sales_order_id == $so->id ? 'selected' : '' }}>{{ $so->so_number }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Customer <span class="text-red-500">*</span></label>
                    <input type="text" id="customer_name" readonly class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-100" value="{{ optional($jobCard->salesOrder->customer)->customer_name ? optional($jobCard->salesOrder->customer)->customer_name . ' (' . optional($jobCard->salesOrder->customer)->code . ')' : '' }}" placeholder="Select Sales Order">
                </div>
            </div>

            <div class="mt-8 mb-8">
                <div class="flex justify-between items-center mb-4">
                    <label class="block text-sm font-medium text-gray-700">Item Details</label>
                    <button type="button" id="add-item" class="btn-primary text-white px-4 py-2 rounded-lg font-semibold">
                        <i class="fas fa-plus mr-2"></i> Add Item
                    </button>
                </div>
                <div id="items-container"></div>
            </div>

            <div class="flex items-center justify-between pt-8 border-t border-gray-200">
                <a href="{{ route('job-card.index') }}" class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-semibold">
                    <i class="fas fa-arrow-left mr-2"></i> Back
                </a>
                <button type="submit" class="btn-success text-white px-8 py-3 rounded-lg font-semibold">
                    <i class="fas fa-save mr-2"></i> Update Job Card
                </button>
            </div>
        </form>
    </div>
</div>

<template id="item-template">
    <div class="item-row p-6 border rounded-lg bg-gray-50 mb-4">
        <div class="grid grid-cols-4 gap-4 mb-4">
            <div>
                <label class="block text-xs text-gray-600 mb-1">Item <span class="text-red-500">*</span></label>
                <select name="items[INDEX][item_id]" class="item-select w-full px-3 py-2 border rounded" required>
                    <option value="">Select Item</option>
                    @foreach($items as $item)
                        <option value="{{ $item->id }}">{{ $item->name ?? $item->item_name ?? (method_exists($item, 'getNameAttribute') ? $item->name : 'Item ' . $item->id) }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs text-gray-600 mb-1">Quantity <span class="text-red-500">*</span></label>
                <input type="number" name="items[INDEX][quantity]" class="quantity w-full px-3 py-2 border rounded" step="0.01" min="0.01" required>
            </div>

            <div>
                <label class="block text-xs text-gray-600 mb-1">Size</label>
                <input type="text" name="items[INDEX][size]" class="size w-full px-3 py-2 border rounded" list="size-list-INDEX">
                <datalist id="size-list-INDEX"></datalist>
            </div>

            <div>
                <label class="block text-xs text-gray-600 mb-1">Color</label>
                <input type="text" name="items[INDEX][color]" class="color w-full px-3 py-2 border rounded" list="color-list-INDEX">
                <datalist id="color-list-INDEX"></datalist>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label for="delivery_date" class="block text-sm font-medium text-gray-700 mb-2">
                    Delivery Date <span class="text-red-500">*</span>
                </label>
                <input type="text" id="delivery_date" name="items[INDEX][delivery_date]" placeholder="dd-mm-yyyy"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg datepicker" required>
            </div>

            <div class="flex items-end">
                <button type="button" class="remove-row bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded font-semibold w-full">
                    <i class="fas fa-trash mr-1"></i> Remove
                </button>
            </div>
        </div>

        <div class="materials-table mt-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Raw Materials (BOM)</label>
            <table class="w-full border">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="border px-3 py-2 text-left text-xs">S.NO</th>
                        <th class="border px-3 py-2 text-left text-xs">MATERIAL</th>
                    </tr>
                </thead>
                <tbody class="bom-tbody">
                    <tr><td colspan="2" class="border px-3 py-2 text-center text-gray-500">Select an item to view materials</td></tr>
                </tbody>
            </table>
        </div>

        <div class="production-stages-section mt-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Production Stages</label>
            <div class="stages-container"></div>
            <button type="button" class="add-stage-btn mt-2 bg-purple-500 hover:bg-purple-600 text-white px-3 py-1 rounded text-sm">
                <i class="fas fa-plus mr-1"></i> Add Stage
            </button>
        </div>
    </div>
</template>

<template id="stage-template">
    <div class="stage-row grid grid-cols-4 gap-4 mb-2 items-center">
        <div>
            <select name="production_stages[STAGE_INDEX][stage_id]" class="production-stage w-full px-3 py-2 border rounded" required>
                <option value="">Select Stage</option>
                @foreach($productionStages as $stage)
                    <option value="{{ $stage->id }}">{{ $stage->stage_name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <input type="text" name="production_stages[STAGE_INDEX][planned_start_date]" class="planned-start w-full px-3 py-2 border rounded datepicker" placeholder="Start Date" required>
        </div>
        <div>
            <input type="text" name="production_stages[STAGE_INDEX][planned_end_date]" class="planned-end w-full px-3 py-2 border rounded datepicker" placeholder="End Date" required>
        </div>
        <div>
            <button type="button" class="remove-stage-btn bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded text-sm">
                <i class="fas fa-trash"></i>
            </button>
        </div>
    </div>
</template>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">

<script>
$(function() {
    function initDatepickers(context = document) {
        $(context).find('.datepicker').datepicker({
            dateFormat: 'dd-mm-yy',
            changeMonth: true,
            changeYear: true
        });
    }

    let itemIndex = 0;
    let stageIndex = 0;

    initDatepickers();

    // Prefill items from $jobCard
    const existingItems = @json($jobCard->items);

    // Sales order change updates customer + items from server
    $('#sales_order_id').on('change', function() {
        const salesOrderId = $(this).val();
        if (!salesOrderId) {
            $('#customer_name').val('');
            $('#items-container').empty();
            return;
        }
        $.ajax({
            url: `/common/get-sales-order/${salesOrderId}`,
            method: 'GET',
            success: function(response) {
                $('#customer_name').val(response.customer ? response.customer.customer_name + ' (' + response.customer.code + ')' : '');
                $('#items-container').empty();
                itemIndex = 0;
                if(response.items && response.items.length > 0) {
                    response.items.forEach(item => addItemRow(item));
                }
            },
            error: function() {
                $('#customer_name').val('');
                $('#items-container').empty();
                alert('Error fetching sales order details');
            }
        });
    });

    $('#add-item').on('click', function() {
        addItemRow();
    });

    function addItemRow(item = null) {
        const template = document.getElementById('item-template');
        const newRow = template.content.cloneNode(true);

        $(newRow).find('[name*="INDEX"]').each(function() {
            const name = $(this).attr('name');
            if(name) $(this).attr('name', name.replace(/INDEX/g, itemIndex));
        });
        $(newRow).find('[id*="INDEX"]').each(function() {
            const id = $(this).attr('id');
            if(id) $(this).attr('id', id.replace(/INDEX/g, itemIndex));
        });
        $(newRow).find('[list*="INDEX"]').each(function() {
            const list = $(this).attr('list');
            if(list) $(this).attr('list', list.replace(/INDEX/g, itemIndex));
        });

        const itemDiv = $(newRow).find('.item-row');
        const select = $(newRow).find('.item-select');

        if(item) {
            // If coming from SO endpoint
            if (item.item_id && item.item_name) {
                select.val(item.item_id);
                if (select.find(`option[value='${item.item_id}']`).length === 0) {
                    select.append(`<option value="${item.item_id}" selected>${item.item_name}</option>`);
                } else {
                    select.val(item.item_id);
                }
                $(newRow).find('.quantity').val(item.quantity ?? '');
            } else {
                // If coming from existing $jobCard->items
                select.val(item.id);
                if (select.find(`option[value='${item.id}']`).length === 0) {
                    const label = item.name || item.item_name || ('Item ' + item.id);
                    select.append(`<option value="${item.id}" selected>${label}</option>`);
                } else {
                    select.val(item.id);
                }
                $(newRow).find('.quantity').val(item.pivot?.quantity ?? item.quantity ?? '');
                $(newRow).find('.size').val(item.pivot?.size ?? item.size ?? '');
                $(newRow).find('.color').val(item.pivot?.color ?? item.color ?? '');
                if (item.pivot?.delivery_date) {
                    const d = new Date(item.pivot.delivery_date);
                    const dd = String(d.getDate()).padStart(2,'0');
                    const mm = String(d.getMonth()+1).padStart(2,'0');
                    const yyyy = d.getFullYear();
                    $(newRow).find('#delivery_date').val(`${dd}-${mm}-${yyyy}`);
                }

                // Prefill stages if present
                if (item.production_stages && Array.isArray(item.production_stages)) {
                    item.production_stages.forEach(s => addProductionStage(itemDiv, s));
                } else if (item.productionStages) {
                    // In case of camelCase from API
                    item.productionStages.forEach(s => addProductionStage(itemDiv, s));
                }
            }

            // BOM rendering when provided
            const tbody = $(newRow).find('.bom-tbody');
            tbody.empty();
            if(item.bill_of_materials) {
                let bomData = item.bill_of_materials;
                if (typeof bomData === 'object' && !Array.isArray(bomData)) bomData = Object.values(bomData);
                if (bomData.length > 0) {
                    bomData.forEach((material, index) => {
                        const materialName = material.raw_material?.name || material.name || 'Unknown Material';
                        const quantityInfo = material.quantity ? ` (Qty: ${material.quantity})` : '';
                        tbody.append(`<tr><td class="border px-3 py-2 text-center">${index + 1}</td><td class="border px-3 py-2">${materialName}${quantityInfo}</td></tr>`);
                    });
                } else {
                    tbody.append('<tr><td colspan="2" class="border px-3 py-2 text-center text-gray-500">No materials found</td></tr>');
                }
            } else {
                tbody.append('<tr><td colspan="2" class="border px-3 py-2 text-center text-gray-500">No BOM data available</td></tr>');
            }
        }

        $(newRow).find('.remove-row').on('click', function() {
            itemDiv.remove();
        });

        $(newRow).find('.add-stage-btn').on('click', function() {
            addProductionStage($(this).closest('.item-row'));
        });

        $('#items-container').append(newRow);

        initDatepickers(itemDiv);

        itemIndex++;
    }

    function addProductionStage(itemRow, stage = null) {
        const stageTemplate = document.getElementById('stage-template');
        const newStage = stageTemplate.content.cloneNode(true);

        $(newStage).find('[name*="STAGE_INDEX"]').each(function() {
            const name = $(this).attr('name');
            if(name) $(this).attr('name', name.replace(/STAGE_INDEX/g, stageIndex));
        });

        if (stage) {
            $(newStage).find('.production-stage').val(stage.stage_id || stage.id || '');

            const setDate = (selector, dateVal) => {
                if (!dateVal) return;
                const d = new Date(dateVal);
                const dd = String(d.getDate()).padStart(2,'0');
                const mm = String(d.getMonth()+1).padStart(2,'0');
                const yyyy = d.getFullYear();
                $(newStage).find(selector).val(`${dd}-${mm}-${yyyy}`);
            };

            setDate('.planned-start', stage.planned_start_date || stage.plannedStartDate);
            setDate('.planned-end', stage.planned_end_date || stage.plannedEndDate);
        }

        $(newStage).find('.remove-stage-btn').on('click', function() {
            $(this).closest('.stage-row').remove();
        });

        itemRow.find('.stages-container').append(newStage);

        initDatepickers(itemRow);

        stageIndex++;
    }

    // Prefill existing items if any
    if (Array.isArray(existingItems) && existingItems.length > 0) {
        existingItems.forEach(addItemRow);
    }
});
</script>
@endsection
