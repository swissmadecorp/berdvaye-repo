<div>
     <!--BerdVaye Invoice item  -->

@push ('footer')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jQuery.Marquee/1.6.1/jquery.marquee.min.js" integrity="sha512-7fmCiigv2+JYVu/jo/8KJ6CLmt4feBRUBiyGNdUBo+3tf6gA/02c6OTf3HW+h5kjCZGHrmSTgIwvvGxGimvEoA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
@endpush

    <!-- Do what you can, with what you have, where you are. - Theodore Roosevelt -->
    <div x-data="{ activeInvoiceTab: 'customer-info' }" wire:ignore.self id="slideover-invoice-container" class="fixed inset-0 w-full h-full invisible z-50">
        <div wire:ignore.self id="slideover-invoice-bg" class="absolute duration-500 ease-out transition-all inset-0 w-full h-full bg-gray-900 opacity-0"></div>
        <div wire:ignore.self id="slideover-invoice" class="absolute duration-500 ease-out transition-all h-full bg-white right-0 top-0 translate-x-full overflow-y-scroll md:w-full w-[390px] dark:bg-gray-900 {{ $memoTransfer ? 'ring-4 ring-inset ring-amber-400' : '' }}" >
            <div class="bg-gray-200 p-3 dark:bg-gray-600 dark:text-gray-300 text-2xl text-gray-500">
                @if ($memoTransfer)
                    <span>Create Invoice from Memo #{{$invoiceId}}</span>
                    <span class="ml-2 inline-flex align-middle rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-amber-800 dark:bg-amber-900 dark:text-amber-200">Transfer Mode</span>
                @elseif ($invoiceId)
                    Edit Invoice #{{$invoiceId}}
                @else
                    New Item
                @endif
            </div>
            <div id="slideover-invoice-child" class="p-2 flex items-center shadow-sm rounded-full justify-center hover:bg-gray-300 cursor-pointer absolute top-0 right-0 m-2">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </div>
            <div wire:ignore.self class="border-b border-gray-200 dark:border-gray-700 dark:bg-black">
                <ul class="flex flex-wrap -mb-px text-sm font-medium text-center" id="default-styled-tab" role="tablist">
                    <li class="me-2" role="presentation">
                        <button wire:ignore.self x-on:click="activeInvoiceTab = 'customer-info'" :class="activeInvoiceTab === 'customer-info' ? 'text-purple-600 border-purple-600 dark:text-purple-500 dark:border-purple-500' : 'text-gray-500 border-transparent'" class="inline-block p-4 border-b-2 rounded-t-lg" id="customer-info-tab" type="button" role="tab" :aria-selected="activeInvoiceTab === 'customer-info'" aria-controls="customer-info">Customer Info</button>
                    </li>

                    <li x-data="{ invoiceid: @entangle('invoiceId'), invoicename: @entangle('invoiceName')}" x-cloak class="me-2" :class="{'hidden': invoiceid === 0 || invoicename === 'On Memo'}" role="presentation">
                        <button wire:ignore.self x-on:click="activeInvoiceTab = 'payments'" :class="activeInvoiceTab === 'payments' ? 'text-purple-600 border-purple-600 dark:text-purple-500 dark:border-purple-500' : 'text-gray-500 border-transparent'" class="inline-block p-4 border-b-2 rounded-t-lg" id="payments-tab" type="button" role="tab" :aria-selected="activeInvoiceTab === 'payments'" aria-controls="payments">Payments</button>
                    </li>
                </ul>
            </div>

            @if ($memoTransfer)
                <div class="m-4 rounded-lg border border-amber-300 bg-amber-50 p-4 text-amber-900 shadow-sm dark:border-amber-700 dark:bg-amber-950 dark:text-amber-100" role="status">
                    <div class="font-semibold">You are creating a new invoice from Memo #{{$invoiceId}}.</div>
                    <div class="mt-1 text-sm">All items shown below will be transferred to the new invoice. Select <strong>Leave on Memo</strong> for any item you do not want to invoice.</div>
                </div>
            @endif

            <div id="default-styled-tab-content">
            <div wire:loading.delay.long class="fixed z-50">
                <div class="text-center fixed left-0 top-0 bg-black/50 w-screen h-screen justify-center items-center z-50">
                    <div role="status" class="flex h-screen inline items-center justify-center">
                        <svg aria-hidden="true" class="inline w-8 h-8 text-gray-200 animate-spin dark:text-gray-600 fill-blue-600" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z" fill="currentColor"/>
                            <path d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z" fill="currentFill"/>
                        </svg>
                        <span class="sr-only">Loading...</span>
                    </div>
                </div>
            </div>

                <div wire:ignore.self x-data="{flex: 1}" x-show="activeInvoiceTab === 'customer-info'" class="p-4 rounded-lg dark:bg-gray-800" id="customer-info" role="tabpanel" aria-labelledby="customer-info-tab">
                    <form>
                        <div class="grid md:gap-16 mb-6 md:grid-cols-3 p-3 pb-5 bg-gray-100 rounded-lg dark:bg-gray-600">
                            <x-input-standard model="customer.created_at" label="created_at" text="Order Date" validation/>
                            <x-select-standard text="Purchased From" label="purchased_from" model="customer.purchased_from" :iterators="$this->purchasedFrom" validation />
                            <div>
                                <label for="cgroup" class="block text-sm font-medium text-gray-900 dark:text-white">Customer Group</label>
                                <select id="cgroup" wire:model.live="customerGroupId" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                                    @foreach($this->customerGroup as $index => $group)
                                        <option value="{{ $index }}">{{ $group }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="grid gap-6 mt-4 md:grid-cols-2">
                            <x-input-standard model="customer.po" label="po" text="PO Number" />

                            <x-select-standard text="Payment Method" extraoption label="method" model="customer.method" :iterators="Payments()" validation />

                        </div>

                        <div class="grid gap-6 mb-5 md:grid-cols-2">
                            @if ($invoiceId)
                            <div>
                                <label class="block text-sm font-medium text-gray-900 dark:text-white">Invoice Id</label>
                                <span class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">{{$invoiceId}}</span>
                            </div>
                            @else
                            <div></div>
                            @endif
                            <x-select-standard text="Payment Options" label="payment_options" model="customer.payment_options" :iterators="PaymentsOptions()" validation />
                        </div>

                        <div class="flex gap-3 items-center pb-2">
                            <input type="checkbox"
                                wire:key="invoice-commercial-{{ $invoiceId }}-{{ (int) ($customer['is_commercial'] ?? false) }}"
                                wire:model.live="customer.is_commercial"
                                id="is_commercial"
                                @checked($customer['is_commercial'] ?? false) />
                            <label for="is_commercial" class="block text-sm font-medium text-gray-900 dark:text-white">Is Commercial</label>
                        </div>

                        <div id="img_loader" class="absolute bg-gray-50 border border-gray-color border-solid h-50 overflow-y-auto p-1.5 shadow-lg hidden z-10">
                            <ul class="w-100 bg-white list-group">
                                @foreach ($this->productImages as $images)
                                    {!!$images !!}
                                @endforeach
                            </ul>
                        </div>

                        <div x-data="{creditAmount: @entangle('creditAmount')}" :class="creditAmount==0 ? 'hidden' : 'block'" class="bg-gray-800 fixed items-center justify-center m-1 p-2 left-1/2 -translate-x-1/2 top-0 rounded-lg text-lg text-red-400 z-10">
                            <span class="inline-flex items-center gap-3">
                                This customer has a credit of {{'$'. number_format($creditAmount,2)}}
                                @role('superadmin|administrator')
                                <button type="button" title="Delete this credit"
                                    wire:click.prevent="deleteCustomerCredit"
                                    wire:confirm="Delete this customer's credit of {{'$'. number_format($creditAmount,2)}}? This cannot be undone."
                                    class="rounded border border-red-400 px-2 py-0.5 text-sm text-red-300 hover:bg-red-500 hover:text-white">Delete</button>
                                @endrole
                            </span>
                        </div>
                        <div x-data="{ newItemId: null }" x-init="$wire.on('itemadded', id => { newItemId = id; $nextTick(() => {
                                let elements = document.querySelectorAll(`[data-id='${newItemId}'][data-name='price']`);
                                if (elements.length > 0) {
                                    elements[elements.length - 1].focus();
                                }
                            }); })" wire:ignore.self class="pl-2 pr-2 relative overflow-x-auto sm:rounded-lg">
                            <table wire:ignore.self class="w-full text-sm text-left rtl:text-right dark:text-gray-400">
                                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                    <tr>
                                        <th scope="col" class="px-4 py-3">Line</th>
                                        <th scope="col" class="px-4 py-3">ID</th>
                                        <th scope="col" class="px-4 py-3">Image</th>
                                        <th scope="col" class="px-4 py-3">Product Name</th>
                                        <th scope="col" class="px-4 py-3">Qty</th>
                                        <th scope="col" class="px-4 py-3">@if ($customer['is_commercial'] ?? false) Commercial Price @else Price @endif</th>
                                        <th scope="col" class="px-4 py-3">Retail</th>
                                        <th scope="col" class="px-4 py-3">Serial</th>
                                        <th scope="col" class="px-4 py-3">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @foreach ($items as $index => $item)
                                <tr data-product-id="{{$item['id']}}" class="odd:bg-white odd:dark:bg-gray-900 even:bg-gray-50 even:dark:bg-gray-800 border-b dark:border-gray-700">
                                        <th class="text-center">
                                        @if ($item['id'])
                                            {{$index+1}}
                                        @endif
                                        </th>
                                        <td class="px-4 py-4">
                                            <a wire:ignore.self @if ($item['id']!=1) @endif data-id="{{$item['id']}}" class="cursor-pointer hover:text-blue-500 px-4 py-2 text-sm text-gray-700 dark:text-gray-200 dark:hover:text-white editproduct"><span style="width: 65px">{{$item['id'] }}</span></a>
                                        </td>
                                        <td class="px-4 py-4"><img class="imgItem" style='width: 80px' src="{{ $item['image'] }}" /></td>
                                        <td class="px-4 py-4">
                                            <div class="flex justify-between relative">
                                                <input class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" wire:model="items.{{$index}}.product_name" type="text">
                                                @if (!empty($item['isReturned']))
                                                    <span class="-top-2 absolute bg-red-500 mr-1 p-0.5 right-0 rounded text-white text-xs pt-0">{{$item['isReturned']}}</span>
                                                @endif
                                            </div>
                                        </td>

                                        <td class="px-4 py-4"><input max="1" min="0" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-16 p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" wire:model.live="items.{{$index}}.qty" type="number" pattern="\d*"></td>

                                        <td class="px-4 py-4">
                                            @if ($customer['is_commercial'] ?? false)
                                                <input wire:model.live="items.{{$index}}.commercial_price" data-id="{{ $item['id'] }}" data-name="commercial_price" id="commercial_price-{{ $index }}" type="text" style="width: 80px" placeholder="0.00" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" pattern="^\d*(\.\d{0,2})?$">

                                                @if ($items[$index]['id'])
                                                @error('items.' . $index . '.commercial_price')
                                                    <div class="text-red-400 font-medium ">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                                @endif
                                            @else
                                                <input wire:model.live="items.{{$index}}.price" data-id="{{ $item['id'] }}" data-name="price" id="price-{{ $index }}" type="text" style="width: 80px" placeholder="0.00" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" pattern="^\d*(\.\d{0,2})?$">

                                                @if ($items[$index]['id'])
                                                @error('items.' . $index . '.price')
                                                    <div class="text-red-400 font-medium ">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                                @endif
                                            @endif
                                        </td>
                                        <td class="px-4 py-4">
                                            <input wire:model.live="items.{{$index}}.cost" data-id="{{ $item['id'] }}" data-name="cost" id="cost-{{ $index }}" type="text" style="width: 80px" placeholder="0.00" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" pattern="^\d*(\.\d{0,2})?$">

                                            @if ($items[$index]['id'])
                                            @error('items.' . $index . '.cost')
                                                <div class="text-red-400 font-medium ">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                            @endif
                                        </td>
                                        <td class="px-4 py-4">
                                            @if ($item['serial'] == "N/A")
                                                <input wire:model.lazy="items.{{$index}}.serial" type="text" class="serial-input bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Serial" />
                                            @else
                                                {{ $item['serial'] }}
                                            @endif
                                        </td>
                                        <td class="px-4 py-4"><a href="#" wire:click.prevent="removeSingleItemById({{ $index }})" class="dark:hover:text-gray-300 font-medium inline-flex items-center justify-center rounded-lg text-base">{{ $memoTransfer ? 'Leave on Memo' : 'Remove' }}</a></td>
                                    </tr>
                                    <tr>
                                    <td colspan="10">
                                            @error('items')
                                                <div class="text-red-400 font-medium text-center text-lg">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </td>
                                    </tr>
                                @endforeach
                                <tr class="odd:bg-white odd:dark:bg-gray-900 even:bg-gray-50 even:dark:bg-gray-800 border-b dark:border-gray-700">
                                    <td></td>
                                    <td colspan="6" class="px-4 py-4"></td>
                                    <td class="px-4 py-4"><input type="text" wire:model.lazy="newProductId" placeholder="Serial" class="serial-input bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" type="text" /></td>
                                    <td colspan="2" class="px-4 py-4"></td>
                                </tr>
                                </tbody>
                                <tfoot class="bg-gray-50 dark:bg-gray-700 dark:text-gray-400 text-gray-700 text-xs uppercase">
                                    <th class="p-4" colspan="8">Items Total</th>
                                    <td colspan="2" class="font-bold text-sm text-right px-5"><span>${{number_format($totalPrice,2)}}</span></td>
                                </tfoot>
                            </table>

                            <div class="pt-4">
                                @if ($returnAmount && !$memoTransfer)
                                <div class="grid gap-2 mb-2 md:grid-cols-3">
                                    <div></div>
                                    <div></div>
                                    <div class="flex pb-2.5 items-center">
                                        <label class="block text-sm font-medium text-gray-900 dark:text-white w-32">Return Amount</label>
                                        <span class="text-right bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 text-red-500 font-medium">
                                            {{ $returnAmount ? ($returnAmount < 0 ? "(".number_format(abs($returnAmount),2).")" : $returnAmount) : '$0.00' }}
                                        </span>
                                    </div>
                                </div>
                                @endif
                                <div class="grid gap-2 mb-2 md:grid-cols-3">
                                    <div></div>
                                    <div></div>
                                    <div class="flex pb-2.5 items-center">
                                        <label for="freight" class="block text-sm font-medium text-gray-900 dark:text-white w-32">Freight</label>
                                        <input id="freight" wire:model.live="customer.freight" class="text-right bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                                    </div>
                                </div>
                                <div class="grid gap-2 mb-2 md:grid-cols-3">
                                    <div></div>
                                    <div></div>
                                    <div class="flex pb-2.5 items-center">
                                        <label for="discount" class="block text-sm font-medium text-gray-900 dark:text-white w-32">Discount</label>
                                        <input id="discount" wire:model.live="customer.discount" class="text-right bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                                    </div>
                                </div>
                                @if ($customerGroupId && $selectedSState == 3956)
                                <div class="grid gap-2 mb-2 md:grid-cols-3">
                                    <div></div>
                                    <div></div>
                                    <div class="flex pb-2.5 items-center">
                                        <label for="tax" class="block text-sm font-medium text-gray-900 dark:text-white w-32">Tax</label>
                                        <input id="tax" disabled wire:model.live="customer.tax" class="text-right bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                                    </div>
                                </div>
                                @endif
                                <div class="grid gap-2 mb-2 md:grid-cols-3">
                                    <div></div>
                                    <div></div>
                                    <x-input-standard position="text-right" model="grandtotal" live="live" label="total" text="Grand Total" flex />
                                </div>
                            </div>
                        </div>

                        <div class="md:flex md:gap-6">
                            <div class="md:w-1/2 pt-3">
                                <div id="billing-collapse" data-accordion="open" >
                                    <h2 id="accordion-collapse-heading-3">
                                        <button type="button" class="dark:bg-gray-600 flex items-center justify-between md:bg-gray-100 rounded-t-xl w-full p-5 font-medium rtl:text-right text-gray-500 border border-gray-200 focus:ring-4 focus:ring-gray-200 dark:focus:ring-gray-800 dark:border-gray-700 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 gap-3" data-accordion-target="#accordion-collapse-body-3" aria-expanded="false" aria-controls="accordion-collapse-body-3">
                                        <span>Billing Address</span>
                                        <svg data-accordion-icon class="w-3 h-3 rotate-180 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5 5 1 1 5"/>
                                        </svg>
                                        </button>
                                    </h2>
                                    <div id="accordion-collapse-body-3" class=" md:block" aria-labelledby="accordion-collapse-heading-3">
                                        <div class="p-5 border border-t-0 border-gray-200 dark:border-gray-700">
                                            <x-input-standard model="customer.b_firstname" label="b_firstname" text="First Name" flex copyto="s_firstname" />
                                            <x-input-standard model="customer.b_lastname" label="b_lastname" text="Last Name" flex copyto="s_lastname" />
                                            <x-input-standard model="customer.b_company" label="b_company" text="Company" flex copyto="s_company" validation />
                                            <x-input-standard model="customer.b_address1" label="b_address1" text="Address 1" flex copyto="s_address1" validation />
                                            <x-input-standard model="customer.b_address2" label="b_address2" text="Address 2" flex copyto="s_address2" validation />
                                            <x-input-standard model="customer.b_phone" label="b_phone" text="Phone" flex copyto="s_phone" validation />
                                            <div wire:ignore class="flex items-center pb-2.5">
                                                <label for="bcountry" class="block w-32 text-sm font-medium text-gray-900 dark:text-white">Country</label>
                                                <select id="bcountry" wire:model.live="selectedBCountry" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                                                    @foreach($this->countries as $country)
                                                        <option value="{{ $country->id }}">{{ $country->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="flex items-center pb-2.5">
                                                <label for="bstate" class="block w-32 text-sm font-medium text-gray-900 dark:text-white">State</label>
                                                <select id="bstate" wire:model.live="selectedBState" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                                                    <option>Select option</option>
                                                    @foreach($this->billingStates as $state)
                                                        <option value="{{ $state->id }}" {{ (string) $state->id === (string) $this->selectedBState ? 'selected' : '' }}>
                                                            {{ $state->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <x-input-standard model="customer.b_city" label="b_city" text="City" flex copyto="s_city" validation />
                                            <x-input-standard model="customer.b_zip" label="b_zip" text="Zip Code" flex copyto="s_zip" validation />
                                            <x-input-standard model="customer.email" label="b_email" text="Email" flex validation />
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="md:w-1/2 pt-3">
                                <div id="shipping-collapse" data-accordion="open" >
                                    <h2 id="accordion-collapse-heading-2">
                                        <button type="button" class="dark:bg-gray-600 flex items-center justify-between md:bg-gray-100 rounded-t-xl w-full p-5 font-medium rtl:text-right text-gray-500 border border-gray-200 focus:ring-4 focus:ring-gray-200 dark:focus:ring-gray-800 dark:border-gray-700 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 gap-3" data-accordion-target="#accordion-collapse-body-2" aria-expanded="false" aria-controls="accordion-collapse-body-2">
                                        <span>Shipping Address</span>
                                        <svg data-accordion-icon class="w-3 h-3 rotate-180 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5 5 1 1 5"/>
                                        </svg>
                                        </button>
                                    </h2>
                                    <div id="accordion-collapse-body-2" class=" md:block" aria-labelledby="accordion-collapse-heading-2">
                                        <div class="p-5 border border-gray-200 dark:border-gray-700">
                                            <x-input-standard model="customer.s_firstname" label="s_firstname" text="First Name" flex live="lazy" />
                                            <x-input-standard model="customer.s_lastname" label="s_lastname" text="Last Name" flex />
                                            <x-input-standard model="customer.s_company" label="s_company" text="Company" flex />
                                            <x-input-standard model="customer.s_address1" label="s_address1" text="Address 1" flex />
                                            <x-input-standard model="customer.s_address2" label="s_address2" text="Address 2" flex />
                                            <x-input-standard model="customer.s_phone" label="s_phone" text="Phone" flex />
                                            <div wire:ignore class="flex items-center pb-2.5">
                                                <label for="scountry" class="block w-32 text-sm font-medium text-gray-900 dark:text-white">Country</label>
                                                <select id="scountry" wire:model.live="selectedSCountry" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                                                    @foreach($this->countries as $country)
                                                        <option value="{{ $country->id }}">{{ $country->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="flex items-center pb-2.5">
                                                <label for="sstate" class="block w-32 text-sm font-medium text-gray-900 dark:text-white">State</label>
                                                <select id="sstate" wire:model.live="selectedSState" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                                                    <option>Select option</option>
                                                    @foreach($this->shippingStates as $state)
                                                        <option value="{{ $state->id }}" {{ (string) $state->id === (string) $this->selectedSState ? 'selected' : '' }}>
                                                            {{ $state->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <x-input-standard model="customer.s_city" label="s_city" text="City" flex />
                                            <x-input-standard model="customer.s_zip" label="s_zip" text="Zip Code" flex live="live"/>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <?php if (!empty($customer['cc_status'])) { ?>
                        <div>
                            <label for="cc_status" class="block text-sm font-medium text-gray-900 dark:text-white mb-2">CC Status</label>
                            <span id="cc_status" wire:model="customer.cc_status" disabled class=" bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">{{$customer['cc_status']}}</span>
                        </div>
                        <?php } ?>

                        <x-input-standard model="customer.tracking" label="tracking" text="Tracking Number" class="pt-4" />

                        <label for="message" class="block text-sm font-medium text-gray-900 dark:text-white">Your comments</label>
                        <textarea id="message" wire:model="customer.comments" rows="4" class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Write your comments here..."></textarea>


                        @if ($invoiceId)
                        <div>
                            @role('superadmin|administrator')
                            @if (!$memoTransfer)
                                @php $buttonText = "Update" @endphp
                            @else
                                @php $buttonText = "Save Invoice" @endphp
                            @endif
                            <button wire:click="saveInvoice()" type="button" class="text-white mt-4 bg-green-700 hover:bg-green-800 focus:ring-4 focus:outline-none focus:ring-green-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-green-600 dark:hover:bg-green-700 dark:focus:ring-green-800">{{$buttonText}}</button>
                            @endrole
                            @if ($memoTransfer)
                            <button wire:click="cancelMemoTransfer()" x-on:click="activeInvoiceTab = 'customer-info'; scrollInvoiceToTop()" type="button" class="mt-4 ml-2 rounded-lg border border-gray-400 bg-white px-5 py-2.5 text-center text-sm font-medium text-gray-700 focus:outline-none focus:ring-4 focus:ring-gray-200 dark:border-gray-500 dark:bg-gray-700 dark:text-gray-200 dark:focus:ring-gray-600">Cancel Transfer</button>
                            @endif
                            @if (isset($customer['method']) && $customer['method'] == "On Memo")
                            <button wire:click="TransferToInvoice()" x-on:click="scrollInvoiceToTop()" type="button" class="text-white mt-4 bg-gray-700 hover:bg-gray-800 focus:ring-4 focus:outline-none focus:ring-gray-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-gray-600 dark:hover:bg-gray-700 dark:focus:ring-gray-800">Make Invoice</button>
                            @endif

                            @role('superadmin|administrator')
                            <button type="button" id="send-invoice" wire:click="sendInvoice()" class="float-right text-white mt-4 bg-darkred hover:bg-red-500 focus:ring-4 focus:outline-none focus:ring-gray-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-gray-600 dark:hover:bg-gray-700 dark:focus:ring-gray-800">Send Invoice</button>
                            @endrole
                            <button type="button" id="print-invoice" class="float-right text-white mt-4 bg-gray-700 hover:bg-gray-800 focus:ring-4 mr-2 focus:outline-none focus:ring-gray-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-gray-600 dark:hover:bg-gray-700 dark:focus:ring-gray-800">Print Invoice</button>
                        </div>
                        @else
                        <button wire:click="saveInvoice()" type="button" class="text-white mt-4 bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Save Invoice</button>
                        @endif
                    </form>
                </div>
                <div wire:ignore.self x-cloak x-show="activeInvoiceTab === 'payments'" class="rounded-lg dark:bg-gray-800" id="payments" role="tabpanel" aria-labelledby="payments-tab">
                    @if ($invoice)
                    <table x-ref="table" class="w-full text-sm text-left rtl:text-right dark:text-gray-400">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                            <tr>
                                <th scope="col" class="px-3 py-3">Amount</th>
                                <th scope="col" class="px-3 py-3">Ref #</th>
                                <th scope="col" class="px-3 py-3">Payment</th>
                                <th scope="col" class="px-3 py-3"></th>
                                <th scope="col" class="px-3 py-3">Date</th>
                                <th scope="col" class="px-3 py-3">Action</th>
                                <th scope="col" class="px-3 py-3"></th>
                            </tr>
                        </head>
                        <tbody>

                            <?php //$totalLeft = $invoice->total ?>
                            <?php $calc = $invoice->total ?>

                            @if (count($invoice->payments))
                            @foreach ($invoice->payments as $payment)
                            <?php //$totalLeft = $totalLeft - $payment->amount ?>
                            <tr class="odd:bg-white hover:bg-gray-50 odd:dark:bg-gray-900 even:bg-gray-50 even:dark:bg-gray-800 border-b dark:border-gray-700">
                                <td class="px-4 py-4">${{ number_format($calc,2) }}</td>
                                <td class="px-4 py-4">{{ $payment->ref }}</td>
                                <td class="text-right">${{ number_format($payment->amount,2) }}</td>
                                <td></td>
                                <td class="px-3 py-2 text-center">{{ $payment->created_at->format('m/d/Y') }}</td>
                                @role('superadmin|administrator')
                                <td class="px-3 py-2 text-center">
                                    <button type="button" wire:confirm="Are you sure you want to delete this payment?" class="rounded-full hover:bg-red-600 bg-red-500 p-2 text-white" wire:click="deletePayment({{$payment->id}})">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                        </svg>
                                    </button>
                                </td>
                                @endrole
                                <td></td>
                            </tr>
                            <?php $calc = $calc - $payment->amount ?>
                            @endforeach
                            @if ($totalLeft > 0)
                            <tr>
                            <td class="align-baseline px-4 py-4"><span class="font-bold">Total Owed:</span>
                                <input type="hidden" name="totalLeft" value="{{$totalLeft}}">
                                </td>
                            <td class="align-baseline px-4 py-4">
                                ${{ number_format($totalLeft,2) }}
                                <input type="hidden" value="{{$totalLeft}}" name="fullamount" class="fullamount">
                            </td>
                            <td class="align-baseline px-4 py-4" colspan='4'>
                                <div class="flex gap-4">
                                    <input type="text" style="width: 120px" wire:model="paymentRef" class="payment_option bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Reference" required>
                                    @error('paymentRef')
                                    <span class="block text-red-400">{{$message}}</span>
                                    @enderror

                                    <input type="text" style="width: 140px" wire:model="paymentAmount" class="payment bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="$ Amount" required>
                                    @error('paymentAmount')
                                    <span class="block text-red-400">{{$message}}</span>
                                    @enderror
                                </div>

                            </td>
                            @role('superadmin|administrator')
                            <td class="align-baseline px-4 py-4">
                                @if ($creditAmount)
                                <button type="button" title="Use available credit" wire:click.prevent="setCreditAmountAndRef" class="rounded align-middle border-solid ease-in-out duration-300 border border-gray-600 p-1 hover:bg-gray-200" aria-label="Left Align">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                    </svg>
                                </button>
                                @endif
                                <button type="button" title="Set full amount of the amount owed" wire:click.prevent="$set('paymentAmount',{{$totalLeft}})" class="rounded align-middle border-solid ease-in-out duration-300 border border-gray-600 p-1 hover:bg-gray-200" aria-label="Left Align">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 17.25v3.375c0 .621-.504 1.125-1.125 1.125h-9.75a1.125 1.125 0 0 1-1.125-1.125V7.875c0-.621.504-1.125 1.125-1.125H6.75a9.06 9.06 0 0 1 1.5.124m7.5 10.376h3.375c.621 0 1.125-.504 1.125-1.125V11.25c0-4.46-3.243-8.161-7.5-8.876a9.06 9.06 0 0 0-1.5-.124H9.375c-.621 0-1.125.504-1.125 1.125v3.5m7.5 10.375H9.375a1.125 1.125 0 0 1-1.125-1.125v-9.25m12 6.625v-1.875a3.375 3.375 0 0 0-3.375-3.375h-1.5a1.125 1.125 0 0 1-1.125-1.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H9.75" />
                                    </svg>
                                </button>
                                <button type="button" title="Apply payment" class="rounded align-middle border-solid ease-in-out duration-300	border border-gray-600 p-1 hover:bg-gray-200" wire:click.prevent="savePayment({{$totalLeft}})" aria-label="Left Align">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                    </svg>
                                </button>
                            </td>
                            @endrole
                        </tr>
                        @elseif ($invoice->status == 1)
                        <td class="align-baseline px-4 py-4" colspan="6" style="text-align: center; color: green">Order has been paid fully</td>
                        @endif
                        @else
                    @if ($invoice->status == 0)
                    <tr>
                        <td class="align-baseline px-4 py-4">
                            ${{ number_format($invoice->total,2) }}
                            <input type="hidden" value="{{$invoice->total}}" name="fullamount" class="fullamount">
                        </td>
                        <td class="align-baseline px-4 py-4">
                        <input type="text" style="width: 120px" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" wire:model="paymentRef" placeholder="Reference" required>
                            @error('paymentRef')
                            <span class="text-red-400 block">{{$message}}</span><br>
                            @enderror
                        </td>
                        <td class="align-baseline px-4 py-4">
                            <input type="text" style="width: 140px" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" wire:model="paymentAmount" x-ref="xref" class="payment" placeholder="$ Amount" required>
                            @error('paymentAmount')
                            <span class="text-red-400 block">{{$message}}</span><br>
                            @enderror

                        </td>
                        @role('superadmin|administrator')
                        <td class="align-baseline px-4 py-4">
                            @if ($creditAmount)
                            <button type="button" wire:click.prevent="setCreditAmountAndRef" class="rounded align-middle border-solid ease-in-out duration-300 border border-gray-600 p-1 hover:bg-gray-200" aria-label="Left Align">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 17.25v3.375c0 .621-.504 1.125-1.125 1.125h-9.75a1.125 1.125 0 0 1-1.125-1.125V7.875c0-.621.504-1.125 1.125-1.125H6.75a9.06 9.06 0 0 1 1.5.124m7.5 10.376h3.375c.621 0 1.125-.504 1.125-1.125V11.25c0-4.46-3.243-8.161-7.5-8.876a9.06 9.06 0 0 0-1.5-.124H9.375c-.621 0-1.125.504-1.125 1.125v3.5m7.5 10.375H9.375a1.125 1.125 0 0 1-1.125-1.125v-9.25m12 6.625v-1.875a3.375 3.375 0 0 0-3.375-3.375h-1.5a1.125 1.125 0 0 1-1.125-1.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H9.75" />
                            </svg>
                            </button>
                            @endif
                            <button type="button" wire:click.prevent="$set('paymentAmount',{{$totalLeft}})" class="rounded align-middle border-solid ease-in-out duration-300 border border-gray-600 p-1 hover:bg-gray-200" aria-label="Left Align">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 17.25v3.375c0 .621-.504 1.125-1.125 1.125h-9.75a1.125 1.125 0 0 1-1.125-1.125V7.875c0-.621.504-1.125 1.125-1.125H6.75a9.06 9.06 0 0 1 1.5.124m7.5 10.376h3.375c.621 0 1.125-.504 1.125-1.125V11.25c0-4.46-3.243-8.161-7.5-8.876a9.06 9.06 0 0 0-1.5-.124H9.375c-.621 0-1.125.504-1.125 1.125v3.5m7.5 10.375H9.375a1.125 1.125 0 0 1-1.125-1.125v-9.25m12 6.625v-1.875a3.375 3.375 0 0 0-3.375-3.375h-1.5a1.125 1.125 0 0 1-1.125-1.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H9.75" />
                            </svg>
                            </button>
                            <button type="button" class="rounded align-middle border-solid ease-in-out duration-300	border border-gray-600 p-1 hover:bg-gray-200" wire:click.prevent="savePayment({{$totalLeft}})" aria-label="Left Align">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                            </button>
                        </td>
                        @endrole
                        <td></td>
                        <td></td>
                    </tr>
                    @elseif ($invoice->status == 1)
                        <td class="align-baseline px-4 py-4" colspan="5" style="text-align: center; color: green">Order has been paid fully</td>
                    @endif
                    @endif
                        </tbody>
                    </table>

                    @if (session()->has('message'))
                        <div id="alert-border-1" class="flex items-center p-4 mb-4 text-blue-800 border-t-4 border-blue-300 bg-blue-50 dark:text-blue-400 dark:bg-gray-800 dark:border-blue-800" role="alert">
                            <svg class="flex-shrink-0 w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z"/>
                            </svg>
                            <div class="ms-3 text-sm font-medium">
                                {{ session('message') }}
                            </div>
                            <button type="button" class="ms-auto -mx-1.5 -my-1.5 bg-blue-50 text-blue-500 rounded-lg focus:ring-2 focus:ring-blue-400 p-1.5 hover:bg-blue-200 inline-flex items-center justify-center h-8 w-8 dark:bg-gray-800 dark:text-blue-400 dark:hover:bg-gray-700" data-dismiss-target="#alert-border-1" aria-label="Close">
                            <span class="sr-only">Dismiss</span>
                            <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                            </svg>
                            </button>
                        </div>
                    @endif
                    @endif
                </div>
            </div>
        </div>
    </div>

    @if ($showOverpaymentModal)
    <div class="fixed inset-0 flex items-center justify-center bg-black/50 p-4" style="z-index: 99999;" wire:key="overpayment-modal">
        <div class="max-w-2xl rounded-xl bg-white shadow-2xl dark:bg-gray-800" role="dialog" aria-modal="true" aria-labelledby="overpayment-title">
            <div class="border-b border-gray-200 p-5 dark:border-gray-700">
                <h2 id="overpayment-title" class="text-xl font-bold text-gray-900 dark:text-white">Apply remaining ${{ number_format($pendingOverpaymentAmount, 2) }}</h2>
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">
                    @if ($allocatingRemainderOnly)
                        There is still money left from this check. Select the next invoice to apply it to.
                    @else
                        ${{ number_format($pendingCurrentAmount, 2) }} will pay off invoice #{{ $invoiceId }}. This customer has other open invoices &mdash; select one for the remaining amount.
                    @endif
                </p>
            </div>

            <div class="max-h-96 space-y-3 overflow-y-auto p-5">
                @foreach ($openInvoiceOptions as $openInvoice)
                <label wire:key="open-invoice-{{ $openInvoice['id'] }}" class="flex cursor-pointer items-center gap-4 rounded-lg border border-gray-200 p-4 hover:bg-gray-50 dark:border-gray-700 dark:hover:bg-gray-700">
                    <input type="radio" wire:model="selectedOverpaymentInvoiceId" value="{{ $openInvoice['id'] }}" class="h-4 w-4 border-gray-300 text-blue-600 focus:ring-blue-500">
                    <span class="flex-1">
                        <span class="block font-semibold text-gray-900 dark:text-white">Invoice #{{ $openInvoice['id'] }}</span>
                        <span class="block text-sm text-gray-600 dark:text-gray-300">{{ $openInvoice['company'] ?: 'Customer invoice' }} - {{ $openInvoice['date'] }}@if ($openInvoice['po']) - PO {{ $openInvoice['po'] }}@endif</span>
                    </span>
                    <span class="text-right">
                        <span class="block text-xs uppercase text-gray-500">Balance due</span>
                        <span class="block font-bold text-gray-900 dark:text-white">${{ number_format($openInvoice['balance'], 2) }}</span>
                        @if ($pendingOverpaymentAmount >= $openInvoice['balance'])
                        <span class="block text-xs text-emerald-700 dark:text-emerald-300">Pays in full</span>
                        @else
                        <span class="block text-xs text-amber-700 dark:text-amber-300">Partial: ${{ number_format($pendingOverpaymentAmount, 2) }}</span>
                        @endif
                    </span>
                </label>
                @endforeach

                @error('selectedOverpaymentInvoiceId')
                <div class="text-sm text-red-600">{{ $message }}</div>
                @enderror
            </div>

            <div class="flex flex-col-reverse gap-3 border-t border-gray-200 p-5 sm:flex-row sm:justify-end dark:border-gray-700">
                <button type="button" wire:click="cancelPendingPayment" class="rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-100 dark:border-gray-600 dark:text-gray-200 dark:hover:bg-gray-700">
                    {{ $allocatingRemainderOnly ? 'Save remainder as credit' : 'Cancel payment' }}
                </button>
                <button type="button" wire:click="applyOverpaymentToInvoice" wire:loading.attr="disabled" wire:target="applyOverpaymentToInvoice" class="rounded-lg bg-blue-700 px-4 py-2.5 text-sm font-medium text-white hover:bg-blue-800 disabled:opacity-50">
                    Apply to selected invoice
                </button>
            </div>
        </div>
    </div>
    @endif

@script
    <script>
        $(function() {

            var getPath = "{{route('ajax.get.customer')}}";
            var mainPath = "{{route('ajax.customer')}}";
            var img_selection;
            const usCountryId = '231';

            window.scrollInvoiceToTop = function() {
                $('#slideover-invoice').stop(true).animate({ scrollTop: 0 }, 900);
            }

            function Slider() {
                //debugger
                $('body').toggleClass('overflow-hidden')
                $('#slideover-invoice-container').toggleClass('invisible')
                $('#slideover-invoice-bg').toggleClass('opacity-0')
                $('#slideover-invoice-bg').toggleClass('opacity-20')
                $('#slideover-invoice').toggleClass('translate-x-full')

                // debugger
                if ($('#slideover-invoice-container').hasClass('invisible')) {
                    window.dispatchEvent(new CustomEvent('invoice-slider-closed'));
                    const productTabButton = document.getElementById('customer-info-tab');
                    if (productTabButton) {
                        productTabButton.click();
                    }
                } else {
                    scrollInvoiceToTop();
                    setTimeout(() => {
                        $('#created_at').focus();
                    }, "400");
                }
            }

            $wire.on('payment-invoice-ready', event => {
                if ($('#slideover-invoice-container').hasClass('invisible')) {
                    Slider();
                }
                $('body').addClass('overflow-hidden');
                const tabId = event.tab === 'payments' ? 'payments-tab' : 'customer-info-tab';
                document.getElementById(tabId)?.click();
                document.getElementById(tabId)?.focus();
            });

            $('.creditAmount').marquee({
                direction: 'left',
                duration: 50000,
                gap: 50,
                delayBeforeStart: 0,
                duplicated: true,
                startVisible: true
            });

            $wire.on('display-message', msg => {
                // debugger
                if (typeof msg[0].hide === typeof undefined)
                    hide = 1
                else hide = msg[0].hide

                if ($wire.$get('fromPage') == 'Invoice' ) {
                    if (hide==1)
                        Slider()
                }
            });

            // $wire.on('itemMsg', msg => {
            //     Swal.fire({
            //         title: "Invoice",
            //         text: msg,
            //     }).then((result) => {
            //         if (result.isConfirmed) {

            //         }
            //     });
            // })

            //$wire.on('itemadded', newItemId => {
                // debugger
                // setTimeout(() => {
                //     let element = document.getElementById(`price-${newItemId}`);
                //     if (element) {
                //         element.focus();
                //     }
                // }, 50);
                // Adjust the delay as needed

            //})

            $(document).on('click', '.editinvoice', function(event) {
                // debugger
                if ($('#slideover-product-container').length > 0 && document.title != "Invoices") {
                    $('#slideover-product-container').css('z-index',50)
                } else if ($('#slideover-payment-container').length > 0 && document.title != "Invoices") {
                    $('#slideover-invoice-container').css('z-index',51)
                    $('#slideover-payment-container').css('z-index',50)
                }
                // if ($('#slideover-invoice-container').hasClass('invisible'))
                // if (document.title != "Products")
                    Slider()
            })

            $(document).on('input propertychange', '.copy', function() {
                //$('input[copyto="'+$(this).attr('copyto')+'"]').val($(this).val());
                //$('#'+$(this).attr('copyto')).val($(this).val());
                // debugger
                $wire.$set('customer.'+$(this).attr('copyto'),$(this).val())
            })

            function normalizePhoneCharacters(value) {
                let normalized = (value || '').replace(/[^\d+\-\s().]/g, '');

                if (normalized.indexOf('+') > 0) {
                    normalized = normalized.replace(/\+/g, '');
                }

                if ((normalized.match(/\+/g) || []).length > 1) {
                    normalized = '+' + normalized.replace(/\+/g, '');
                }

                return normalized;
            }

            function formatUsPhone(value) {
                const digits = (value || '').replace(/\D/g, '');
                const normalizedDigits = digits.length === 11 && digits.startsWith('1')
                    ? digits.substring(1)
                    : digits;

                if (normalizedDigits.length !== 10) {
                    return normalizePhoneCharacters(value).replace(/\s+/g, ' ').trim();
                }

                return `(${normalizedDigits.substring(0, 3)}) ${normalizedDigits.substring(3, 6)}-${normalizedDigits.substring(6)}`;
            }

            function getPhoneModelName(fieldId) {
                return fieldId === 'b_phone' ? 'customer.b_phone' : 'customer.s_phone';
            }

            function getPhoneCountryId(fieldId) {
                const selector = fieldId === 'b_phone' ? '#bcountry' : '#scountry';
                const selectedCountry = $(selector).val();

                if (selectedCountry !== undefined && selectedCountry !== null && selectedCountry !== '') {
                    return String(selectedCountry);
                }

                return String(fieldId === 'b_phone' ? $wire.$get('selectedBCountry') : $wire.$get('selectedSCountry'));
            }

            function syncPhoneField($field, value) {
                $field.val(value);
                $wire.$set(getPhoneModelName($field.attr('id')), value);
            }

            function updatePhoneFieldUi() {
                ['#b_phone', '#s_phone'].forEach(selector => {
                    const $field = $(selector);

                    if (!$field.length) {
                        return;
                    }

                    if (typeof $field.unmask === 'function') {
                        $field.unmask();
                    }

                    const isUsNumber = getPhoneCountryId($field.attr('id')) === usCountryId;

                    $field.attr('placeholder', isUsNumber ? '(555) 555-5555' : '+44 20 7946 0958');
                    $field.attr('inputmode', 'tel');
                });
            }

            function formatPhoneField(field, shouldFormat) {
                const $field = $(field);

                if (!$field.length) {
                    return;
                }

                const cleanedValue = normalizePhoneCharacters($field.val());
                const isUsNumber = getPhoneCountryId($field.attr('id')) === usCountryId;
                const nextValue = shouldFormat && isUsNumber
                    ? formatUsPhone(cleanedValue)
                    : cleanedValue;

                if ($field.val() !== nextValue) {
                    syncPhoneField($field, nextValue);
                }
            }

            $(document)
                .off('input.invoicePhoneFormatter blur.invoicePhoneFormatter', '#b_phone, #s_phone')
                .on('input.invoicePhoneFormatter', '#b_phone, #s_phone', function() {
                    formatPhoneField(this, false);
                })
                .on('blur.invoicePhoneFormatter', '#b_phone, #s_phone', function() {
                    formatPhoneField(this, true);
                });

            $(document)
                .off('change.invoicePhoneFormatter', '#bcountry, #scountry')
                .on('change.invoicePhoneFormatter', '#bcountry, #scountry', function() {
                    updatePhoneFieldUi();
                    formatPhoneField('#b_phone', true);
                    formatPhoneField('#s_phone', true);
                });

            $wire.on('setupPhoneMask', () => {
                updatePhoneFieldUi();
                formatPhoneField('#b_phone', true);
                formatPhoneField('#s_phone', true);
            })

            updatePhoneFieldUi();
            formatPhoneField('#b_phone', true);
            formatPhoneField('#s_phone', true);

            $("#created_at").mask("99/99/9999",
                {
                    placeholder:"mm/dd/yyyy",
                    onComplete:function(cep){
                        $wire.$set('customer.created_at',cep)
                    },
                    onChange: function(cep){
                        if (cep == "")
                            $wire.$set('customer.created_at',cep)
                    },
                });

            $("#s_phone").mask("(999) 999-9999",
            {
                onComplete:function(cep){
                    $wire.$set('customer.s_phone',cep)
                },
                onChange: function(cep){
                    if (cep == "")
                        $wire.$set('customer.s_phone',cep)
                },
            });


            $("#b_phone").mask("(999) 999-9999",
            {
                onComplete:function(cep){
                    $wire.$set('customer.b_phone',cep)
                },
                onChange: function(cep){
                    if (cep == "")
                        $wire.$set('customer.b_phone',cep)
                },
            });

            $(document).on('click', '#print-invoice', function() {
                let id = $wire.$get("invoiceId");
                printWindow = window.open('/admin/orders/'+id+'/print', 'new', 'toolbar=no,scrollbars=yes,resizable=yes,top=300,left=500,width=800,height=600');
                var printAndClose = function() {
                    if (printWindow.document.readyState == 'complete') {
                        printWindow.print();
                        clearInterval(sched);
                    }
                }
                var sched = setInterval(printAndClose, 1000);
            })

            $('#b_firstname').devbridgeAutocomplete({
                serviceUrl: mainPath,
                showNoSuggestionNotice : true,
                minChars: 3,
                zIndex: 900,
                onSelect: function (suggestion) {
                    $wire.$call('setCustomerInfo', suggestion)
                    // $wire.$set('items.s_firstname',suggestion.value);
                }
            });

            $('.serial-input').devbridgeAutocomplete({
                serviceUrl: "{{route('find.product')}}",
                showNoSuggestionNotice : true,
                width: 250,
                minChars: 1,
                zIndex: 900,
                onSelect: function (suggestion) {
                    $wire.$call('setProductRow', suggestion)
                    // $wire.$set('items.s_firstname',suggestion.value);
                }
            });

            window.closeAndClearFields = function() {
                $wire.$call('clearFields');
                Slider();
            }

            window.addEventListener('keydown', function(event) {
                if (event.key === 'Escape') {
                    if (!$('#slideover-invoice-container').hasClass('invisible')) {
                        closeAndClearFields();
                    } if ($('#slideover-product-container').length && !$('#slideover-product-container').hasClass('invisible'))
                        closeFields();
                }
            });

            $(document).on('click', '#slideover-invoice-child', function() {
                closeAndClearFields();
            })

            $('#newinvoice').click(function() {
                Slider()
            })

            // Hide menu when clicking anywhere outside
            $(document).on("click", function () {
                $("#img_loader").addClass("hidden").removeData("active-button");
            });

            $(document).on("click", "#img_loader ul li", function () {
                img_selection.attr('src', $(this).find('img').attr('src'));
                img_selection.parent().find('input').eq(2).val(img_selection.attr('src'));

                const menu = $("#img_loader");
                const productId = menu.data("product-id");
                const row = menu.data("row");

                debugger
                $wire.$call('updateItemImage', productId,img_selection.attr('src'));
            });

            $(document).on('click', '.imgItem', function(e) {
                e.stopPropagation(); // Prevent closing when clicking the button

                debugger
                let menu = $("#img_loader");
                let button = $(this);
                let container = $('#slideover-invoice');
                const containerOffset = container.offset()?.top || 0;
                const containerScrollTop = container.scrollTop(); // <<< add this!

                const row = button.closest("tr"); // or any container you want
                const productId = row.data("product-id");

                menu.data("product-id", productId);
                menu.data("row", row);

                img_selection = button;
                let buttonOffset = button.offset();
                let buttonHeight = button.outerHeight();
                let menuHeight = menu.outerHeight();
                let windowHeight = $(window).height();
                let scrollTop = $(window).scrollTop(); // Get scroll position

                let spaceBelow = windowHeight + scrollTop - (buttonOffset.top + buttonHeight);
                let spaceAbove = buttonOffset.top - scrollTop;

                let topPosition;

                // Show below if there's space, otherwise show above
                if (spaceBelow >= menuHeight || spaceBelow > spaceAbove) {
                    topPosition = buttonOffset.top + buttonHeight + 5 - containerOffset + containerScrollTop;
                } else {
                    topPosition = buttonOffset.top - menuHeight - 5 - containerOffset + containerScrollTop;
                }

                // Check if the menu is already open for the same button
                if (menu.is(":visible") && menu.data("active-button") === button[0]) {
                    menu.addClass("hidden").removeData("active-button"); // Hide menu
                } else {

                    menu.css({
                        top: topPosition + "px",
                        left: buttonOffset.left + "px",
                    }).removeClass("hidden").data("active-button", button[0]); // Show menu and store active button
                    menu.scrollTop(0);
                }
                // $('#img_loader').show();

            })

        })
    </script>
@endscript

</div>
