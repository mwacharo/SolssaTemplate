<template>
    <AppLayout>
        <div class="min-h-screen bg-gray-50 p-6">
            <!-- Page Header -->
            <div class="bg-white rounded-lg shadow-sm mb-6 p-4">
                <div class="flex items-center justify-between flex-wrap gap-4">
                    <!-- Title + Count -->
                    <div class="flex items-center gap-4">
                        <h1 class="text-2xl font-bold text-gray-900">
                            Scan &amp; Dispatch orders
                        </h1>
                        <div
                            class="flex items-center gap-1 border border-gray-300 rounded px-3 py-1 text-sm text-gray-700"
                        >
                            <span
                                >{{ pagination.from }}-{{ pagination.to }} /
                                {{ pagination.total }}</span
                            >
                            <svg
                                class="w-4 h-4 ml-1 text-gray-500"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M19 9l-7 7-7-7"
                                />
                            </svg>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex flex-wrap gap-2">
                        <button
                            @click="openScanDispatchDialog"
                            class="flex items-center gap-2 px-4 py-2 bg-yellow-600 hover:bg-yellow-700 text-white text-sm font-medium rounded-lg transition-colors"
                        >
                            <svg
                                class="w-5 h-5"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"
                                />
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10l2 2h10l2-2z"
                                />
                            </svg>
                            Scan &amp; Dispatch orders
                        </button>

                        <!-- <button
                            class="flex items-center gap-2 px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white text-sm font-medium rounded-lg transition-colors"
                        >
                            <svg
                                class="w-4 h-4"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"
                                />
                            </svg>
                            Download Picklist
                        </button>

                        <button
                            class="flex items-center gap-2 px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white text-sm font-medium rounded-lg transition-colors"
                        >
                            <svg
                                class="w-4 h-4"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"
                                />
                            </svg>
                            Reschedule orders
                        </button>

                       

                        <button
                            class="flex items-center gap-2 px-4 py-2 bg-green-500 hover:bg-green-600 text-white text-sm font-medium rounded-lg transition-colors"
                        >
                            <svg
                                class="w-4 h-4"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
                                />
                            </svg>
                            Rescheduled to Awaiting Dispatch
                        </button>

                        <button
                            class="flex items-center gap-2 px-4 py-2 bg-lime-500 hover:bg-lime-600 text-white text-sm font-medium rounded-lg transition-colors"
                        >
                            <svg
                                class="w-4 h-4"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
                                />
                            </svg>
                            Affect Deliveryman
                        </button> -->

                        <!-- Undispatch Orders -->
                        <button
                            @click="openUndispatchDialog"
                            class="px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white text-sm font-medium rounded-lg flex items-center gap-2 transition-colors duration-200 shadow-sm"
                        >
                            <svg
                                class="w-5 h-5"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            >
                                <path d="M1 3h15v13H1z" />
                                <path d="M16 8h4l3 3v5h-7" />
                                <circle cx="5.5" cy="18.5" r="2.5" />
                                <circle cx="18.5" cy="18.5" r="2.5" />
                            </svg>

                            Undispatch Orders
                        </button>

                        <!-- Bulk Return -->
                        <button
                            @click="openReturnDialog"
                            class="px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white text-sm font-medium rounded-lg flex items-center gap-2 transition-colors duration-200 shadow-sm"
                        >
                            <svg
                                class="w-5 h-5"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            >
                                <path d="M12 22 3 17V7l9-5 9 5v5" />
                                <path d="m3 7 9 5 9-5" />
                                <path d="M12 22V12" />
                                <path d="m7.5 4.5 9 5" />
                                <path d="M16 18h6" />
                            </svg>

                            Bulk Return
                        </button>

                        <!-- Reverse Delivery -->
                        <button
                            @click="openReverseDialog"
                            class="px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white text-sm font-medium rounded-lg flex items-center gap-2 transition-colors duration-200 shadow-sm"
                        >
                            <svg
                                class="w-5 h-5"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            >
                                <path d="M3 12a9 9 0 1 1 9 9" />
                                <path d="M3 4v8h8" />
                            </svg>

                            Reverse Delivery
                        </button>
                    </div>
                </div>
            </div>

            <!-- Orders Table -->
            <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-blue-600 text-white">
                            <tr>
                                <th class="px-4 py-3 text-left">
                                    <input type="checkbox" class="rounded" />
                                </th>
                                <th
                                    class="px-4 py-3 text-left text-sm font-semibold"
                                >
                                    ORDER NO
                                </th>
                                <th
                                    class="px-4 py-3 text-left text-sm font-semibold"
                                >
                                    CUSTOMER
                                </th>
                                <th
                                    class="px-4 py-3 text-left text-sm font-semibold"
                                >
                                    ADDRESS
                                </th>
                                <th
                                    class="px-4 py-3 text-left text-sm font-semibold"
                                >
                                    SELLER
                                </th>
                                <th
                                    class="px-4 py-3 text-left text-sm font-semibold"
                                >
                                    DETAILS
                                </th>
                                <th
                                    class="px-4 py-3 text-left text-sm font-semibold"
                                >
                                    ZONE
                                </th>
                                <th
                                    class="px-4 py-3 text-left text-sm font-semibold"
                                >
                                    TRACKING NUMBER
                                </th>
                                <th
                                    class="px-4 py-3 text-left text-sm font-semibold"
                                >
                                    TOTAL PRICE
                                </th>
                                <th
                                    class="px-4 py-3 text-left text-sm font-semibold"
                                >
                                    STATUS
                                </th>
                                <th
                                    class="px-4 py-3 text-left text-sm font-semibold"
                                >
                                    DELIVERY MAN
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td
                                    colspan="11"
                                    class="px-4 py-12 text-center text-gray-400 text-sm"
                                >
                                    No items
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div
                    class="flex justify-center items-center py-4 bg-gray-50 border-t"
                >
                    <button
                        class="px-3 py-1 border border-red-400 text-red-600 rounded text-sm font-medium"
                    >
                        1
                    </button>
                </div>
            </div>
        </div>

        <!-- ===== SCAN & DISPATCH DIALOG ===== -->
        <Teleport to="body">
            <Transition name="modal">
                <div
                    v-if="dialogOpen"
                    class="fixed inset-0 z-50 flex items-center justify-center p-4"
                    @click.self="closeDialog"
                >
                    <!-- Backdrop -->
                    <div
                        class="absolute inset-0 bg-black/50 backdrop-blur-sm"
                        @click="closeDialog"
                    ></div>

                    <!-- Dialog -->
                    <div
                        class="relative bg-white rounded-2xl shadow-2xl w-full max-w-4xl max-h-[90vh] flex flex-col overflow-hidden"
                    >
                        <!-- Dialog Header -->
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h2
                                class="text-xl font-bold text-gray-900 text-center"
                            >
                                Dispatch orders /
                                <span class="text-blue-600"
                                    >{{ scannedOrders.length }} selected</span
                                >
                            </h2>
                        </div>

                        <!-- Dialog Body -->
                        <div class="flex-1 overflow-y-auto p-6 space-y-5">
                            <!-- City / Zone Row -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <!-- City From -->
                                <!-- <div>
                                    <label
                                        class="block text-sm font-semibold text-red-600 mb-1"
                                        >CITY FROM
                                        <span class="text-red-500"
                                            >*</span
                                        ></label
                                    >
                                    <select
                                        v-model="form.cityFrom"
                                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                    >
                                        <option value="">
                                            Select city from
                                        </option>
                                        <option
                                            v-for="city in cityOptions"
                                            :key="city.id"
                                            :value="city.id"
                                        >
                                            {{ city.name }}
                                        </option>
                                    </select>
                                </div>

                                <div>
                                    <label
                                        class="block text-sm font-semibold text-red-600 mb-1"
                                        >ZONE FROM
                                        <span class="text-red-500"
                                            >*</span
                                        ></label
                                    >
                                    <select
                                        v-model="form.zoneFrom"
                                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                    >
                                        <option value="">
                                            Select zone from
                                        </option>
                                        <option
                                            v-for="zone in zoneFromOptions"
                                            :key="zone.id"
                                            :value="zone.id"
                                        >
                                            {{ zone.name }}
                                        </option>
                                    </select>
                                </div> -->

                                <!-- City To -->
                                <div>
                                    <label
                                        class="block text-sm font-semibold text-red-600 mb-1"
                                        >CITY TO
                                        <span class="text-red-500"
                                            >*</span
                                        ></label
                                    >
                                    <select
                                        v-model="form.cityTo"
                                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                    >
                                        <option value="">Select city to</option>
                                        <option
                                            v-for="city in cityOptions"
                                            :key="city.id"
                                            :value="city.id"
                                        >
                                            {{ city.name }}
                                        </option>
                                    </select>
                                </div>

                                <!-- Zone To -->
                                <div>
                                    <label
                                        class="block text-sm font-semibold text-red-600 mb-1"
                                        >ZONE TO
                                        <span class="text-red-500"
                                            >*</span
                                        ></label
                                    >
                                    <select
                                        v-model="form.zoneTo"
                                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                    >
                                        <option value="">Select zone to</option>
                                        <option
                                            v-for="zone in zoneToOptions"
                                            :key="zone.id"
                                            :value="zone.id"
                                        >
                                            {{ zone.name }}
                                        </option>
                                    </select>
                                </div>
                            </div>

                            <!-- Delivery Man -->
                            <div>
                                <label
                                    class="block text-sm font-semibold text-red-600 mb-1"
                                    >DELIVERY MAN
                                    <span class="text-red-500">*</span></label
                                >
                                <select
                                    v-model="form.deliveryMan"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                >
                                    <option value="">
                                        Select a delivery man
                                    </option>
                                    <option
                                        v-for="rider in riderOptions"
                                        :key="rider.id"
                                        :value="rider.id"
                                    >
                                        {{ rider.name }}
                                    </option>
                                </select>
                            </div>

                            <!-- Courrier (optional) -->
                            <div>
                                <label
                                    class="block text-sm font-semibold text-gray-700 mb-1"
                                    >COURRIER</label
                                >
                                <select
                                    v-model="form.courrier"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                >
                                    <option value="">
                                        Select a courrier (optional)
                                    </option>
                                    <option
                                        v-for="c in courrierOptions"
                                        :key="c.id"
                                        :value="c.id"
                                    >
                                        {{ c.name }}
                                    </option>
                                </select>
                            </div>

                            <!-- Scan Mode Toggle -->
                            <div class="flex gap-2">
                                <button
                                    @click="scanMode = 'one'"
                                    :class="[
                                        'px-4 py-1.5 rounded-full text-sm font-medium border transition-colors',
                                        scanMode === 'one'
                                            ? 'bg-red-100 border-red-400 text-red-700'
                                            : 'bg-white border-gray-300 text-gray-600 hover:bg-gray-50',
                                    ]"
                                >
                                    Scan One by One
                                </button>
                                <button
                                    @click="scanMode = 'bulk'"
                                    :class="[
                                        'px-4 py-1.5 rounded-full text-sm font-medium border transition-colors',
                                        scanMode === 'bulk'
                                            ? 'bg-blue-100 border-blue-400 text-blue-700'
                                            : 'bg-white border-gray-300 text-gray-600 hover:bg-gray-50',
                                    ]"
                                >
                                    Bulk Input (comma or line separated)
                                </button>

                                <!-- add button to search order with selected city to or zone to  and where their deleivery date is today or tommow  -->
                            </div>

                            <!-- Search / Scan Input -->
                            <div>
                                <label
                                    class="block text-sm font-semibold text-red-600 mb-1"
                                >
                                    SEARCH ORDERS (AWAITING DISPATCH, BY
                                    TRACKING NUMBER)
                                </label>

                                <!-- One by one -->
                                <div
                                    v-if="scanMode === 'one'"
                                    class="flex gap-2"
                                >
                                    <input
                                        v-model="scanInput"
                                        @keyup.enter="scanOrder"
                                        type="text"
                                        placeholder="Scan or type tracking number and press Enter..."
                                        class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                        autofocus
                                    />
                                    <button
                                        @click="scanOrder"
                                        class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded-lg transition-colors"
                                    >
                                        Add
                                    </button>
                                </div>

                                <!-- Bulk -->
                                <div v-else>
                                    <textarea
                                        v-model="bulkInput"
                                        placeholder="Enter tracking numbers separated by commas or new lines..."
                                        rows="4"
                                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none"
                                    ></textarea>
                                    <button
                                        @click="processBulkInput"
                                        class="mt-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded-lg transition-colors"
                                    >
                                        Process
                                    </button>
                                </div>
                            </div>

                            <!-- Scanned Orders Table -->
                            <div
                                class="border border-gray-200 rounded-lg overflow-hidden"
                            >
                                <table class="w-full">
                                    <thead class="bg-blue-600 text-white">
                                        <tr>
                                            <th
                                                class="px-3 py-2 text-left text-xs font-semibold"
                                            >
                                                ORDER ID
                                            </th>
                                            <th
                                                class="px-3 py-2 text-left text-xs font-semibold"
                                            >
                                                SELLER
                                            </th>
                                            <th
                                                class="px-3 py-2 text-left text-xs font-semibold"
                                            >
                                                CUSTOMER NAME
                                            </th>
                                            <th
                                                class="px-3 py-2 text-left text-xs font-semibold"
                                            >
                                                SHIPPING DATE
                                            </th>
                                            <th
                                                class="px-3 py-2 text-left text-xs font-semibold"
                                            >
                                                TRACKING NUMBER
                                            </th>
                                            <th
                                                class="px-3 py-2 text-left text-xs font-semibold"
                                            >
                                                TOTAL PRICE
                                            </th>
                                            <th
                                                class="px-3 py-2 text-left text-xs font-semibold"
                                            >
                                                SHIPPING STATUS
                                            </th>
                                            <th
                                                class="px-3 py-2 text-left text-xs font-semibold"
                                            >
                                                ACTIONS
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-if="scannedOrders.length === 0">
                                            <td
                                                colspan="8"
                                                class="px-4 py-8 text-center text-gray-400 text-sm"
                                            >
                                                No items
                                            </td>
                                        </tr>
                                        <tr
                                            v-for="(
                                                order, index
                                            ) in scannedOrders"
                                            :key="order.id"
                                            class="border-t border-gray-100 hover:bg-gray-50"
                                        >
                                            <td
                                                class="px-3 py-2 text-sm font-mono"
                                            >
                                                {{ order.id }}
                                            </td>
                                            <td class="px-3 py-2 text-sm">
                                                {{ order.seller }}
                                            </td>
                                            <td class="px-3 py-2 text-sm">
                                                {{ order.customerName }}
                                            </td>
                                            <td class="px-3 py-2 text-sm">
                                                {{ order.shippingDate }}
                                            </td>
                                            <td
                                                class="px-3 py-2 text-sm font-mono"
                                            >
                                                {{ order.trackingNumber }}
                                            </td>
                                            <td class="px-3 py-2 text-sm">
                                                KSH {{ order.totalPrice }}
                                            </td>
                                            <td class="px-3 py-2 text-sm">
                                                <span
                                                    class="px-2 py-0.5 bg-yellow-100 text-yellow-800 rounded text-xs"
                                                    >{{
                                                        order.shippingStatus
                                                    }}</span
                                                >
                                            </td>
                                            <td class="px-3 py-2">
                                                <button
                                                    @click="removeOrder(index)"
                                                    class="p-1 text-red-500 hover:bg-red-50 rounded"
                                                    title="Remove"
                                                >
                                                    <svg
                                                        class="w-4 h-4"
                                                        fill="none"
                                                        stroke="currentColor"
                                                        viewBox="0 0 24 24"
                                                    >
                                                        <path
                                                            stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M6 18L18 6M6 6l12 12"
                                                        />
                                                    </svg>
                                                </button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <!-- Error message -->
                            <div
                                v-if="scanError"
                                class="text-red-600 text-sm bg-red-50 border border-red-200 rounded-lg px-4 py-2"
                            >
                                {{ scanError }}
                            </div>
                        </div>

                        <!-- Dialog Footer -->
                        <div
                            class="px-6 py-4 border-t border-gray-200 flex justify-end gap-3"
                        >
                            <button
                                @click="closeDialog"
                                class="px-6 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-lg transition-colors"
                            >
                                Cancel
                            </button>
                            <button
                                @click="dispatchOrders"
                                :disabled="
                                    scannedOrders.length === 0 ||
                                    // !form.cityFrom ||
                                    !form.cityTo ||
                                    !form.deliveryMan ||
                                    dispatching
                                "
                                class="px-6 py-2 bg-red-600 hover:bg-red-700 disabled:opacity-50 disabled:cursor-not-allowed text-white text-sm font-medium rounded-lg transition-colors flex items-center gap-2"
                            >
                                <span
                                    v-if="dispatching"
                                    class="animate-spin rounded-full h-4 w-4 border-b-2 border-white"
                                ></span>
                                Dispatch Orders
                            </button>
                        </div>
                    </div>
                </div>
            </Transition>
        </Teleport>

        <!-- Reverse Delivery Dialog -->
        <Teleport to="body">
            <Transition>
                <div
                    v-if="showReverseDialog"
                    class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
                >
                    <div
                        class="bg-white rounded-xl shadow-xl w-full max-w-7xl max-h-[90vh] flex flex-col"
                    >
                        <!-- Dialog Header -->
                        <div
                            class="px-6 py-4 border-b border-gray-200 flex items-center justify-between"
                        >
                            <div>
                                <h2 class="text-lg font-bold text-gray-800">
                                    Reverse Delivery
                                </h2>

                                <p class="text-sm text-gray-500 mt-1">
                                    Reverse mistakenly delivered orders to In
                                    transit.
                                </p>
                            </div>

                            <button
                                @click="closeReverseDialog"
                                :disabled="reversing"
                                class="text-gray-500 hover:text-red-600 text-2xl"
                            >
                                &times;
                            </button>
                        </div>

                        <!-- Dialog Body -->
                        <div class="flex-1 overflow-y-auto p-6 space-y-5">
                            <!-- Warning -->
                            <div
                                class="bg-yellow-50 border border-yellow-200 rounded-lg p-4"
                            >
                                <h3
                                    class="text-sm font-semibold text-yellow-800"
                                >
                                    Delivery Reversal Notice
                                </h3>

                                <p class="text-sm text-yellow-700 mt-1">
                                    Only orders with Delivered status can be
                                    reversed. All selected orders will be moved
                                    to In transit. A reversal reason is required
                                    for every order.
                                </p>
                            </div>

                            <!-- Status Transition -->
                            <div class="flex items-center gap-3">
                                <span
                                    class="px-4 py-2 bg-green-100 text-green-700 rounded-lg text-sm font-semibold"
                                >
                                    Delivered
                                </span>

                                <span class="text-gray-500">&rarr;</span>

                                <span
                                    class="px-4 py-2 bg-blue-100 text-blue-700 rounded-lg text-sm font-semibold"
                                >
                                    In transit
                                </span>
                            </div>

                            <!-- Scan Mode Toggle -->
                            <div class="flex flex-wrap gap-2">
                                <button
                                    @click="reverseScanMode = 'one'"
                                    :disabled="reverseScanning || reversing"
                                    :class="[
                                        'px-4 py-1.5 rounded-full text-sm font-medium border transition-colors',
                                        reverseScanMode === 'one'
                                            ? 'bg-red-100 border-red-400 text-red-700'
                                            : 'bg-white border-gray-300 text-gray-600 hover:bg-gray-50',
                                    ]"
                                >
                                    Scan One by One
                                </button>

                                <button
                                    @click="reverseScanMode = 'bulk'"
                                    :disabled="reverseScanning || reversing"
                                    :class="[
                                        'px-4 py-1.5 rounded-full text-sm font-medium border transition-colors',
                                        reverseScanMode === 'bulk'
                                            ? 'bg-blue-100 border-blue-400 text-blue-700'
                                            : 'bg-white border-gray-300 text-gray-600 hover:bg-gray-50',
                                    ]"
                                >
                                    Bulk Input (comma or line separated)
                                </button>
                            </div>

                            <!-- Search / Scan Input -->
                            <div>
                                <label
                                    class="block text-sm font-semibold text-red-600 mb-1"
                                >
                                    SEARCH ORDERS (DELIVERED, BY TRACKING
                                    NUMBER)
                                </label>

                                <!-- One by One -->
                                <div
                                    v-if="reverseScanMode === 'one'"
                                    class="flex gap-2"
                                >
                                    <input
                                        v-model="reverseScanInput"
                                        @keyup.enter="scanReverseOrder"
                                        :disabled="reverseScanning || reversing"
                                        type="text"
                                        placeholder="Scan or type tracking number and press Enter..."
                                        class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500"
                                    />

                                    <button
                                        @click="scanReverseOrder"
                                        :disabled="reverseScanning || reversing"
                                        class="px-4 py-2 bg-blue-600 hover:bg-blue-700 disabled:opacity-50 text-white text-sm rounded-lg"
                                    >
                                        Add
                                    </button>
                                </div>

                                <!-- Bulk Input -->
                                <div v-else>
                                    <textarea
                                        v-model="reverseBulkInput"
                                        :disabled="reverseScanning || reversing"
                                        placeholder="Enter tracking numbers separated by commas or new lines..."
                                        rows="4"
                                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 resize-none"
                                    ></textarea>

                                    <button
                                        @click="processReverseBulkInput"
                                        :disabled="reverseScanning || reversing"
                                        class="mt-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 disabled:opacity-50 text-white text-sm rounded-lg"
                                    >
                                        {{
                                            reverseScanning
                                                ? "Processing..."
                                                : "Process"
                                        }}
                                    </button>
                                </div>
                            </div>

                            <!-- Common Status Notes -->
                            <div
                                class="bg-gray-50 border border-gray-200 rounded-lg p-4"
                            >
                                <label
                                    class="block text-sm font-semibold text-gray-700 mb-2"
                                >
                                    COMMON REVERSAL REASON (OPTIONAL)
                                </label>

                                <textarea
                                    v-model="commonReverseNotes"
                                    :disabled="reversing"
                                    rows="2"
                                    placeholder="Enter a common reason for all selected orders..."
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm resize-none focus:ring-2 focus:ring-blue-500"
                                ></textarea>

                                <button
                                    @click="applyCommonReverseNotes"
                                    :disabled="
                                        !commonReverseNotes.trim() ||
                                        reverseOrdersList.length === 0 ||
                                        reversing
                                    "
                                    class="mt-2 px-4 py-2 bg-gray-700 hover:bg-gray-800 disabled:opacity-50 text-white text-sm rounded-lg"
                                >
                                    Apply to All Orders
                                </button>
                            </div>

                            <!-- Order Summary -->
                            <div class="flex justify-between items-center">
                                <span
                                    class="text-sm font-semibold text-gray-700"
                                >
                                    Selected Orders:
                                    {{ reverseOrdersList.length }}
                                </span>

                                <span
                                    v-if="missingReverseNotes > 0"
                                    class="text-sm text-red-600"
                                >
                                    {{ missingReverseNotes }} orders missing
                                    status notes
                                </span>
                            </div>

                            <!-- Scanned Orders Table -->
                            <div
                                class="border border-gray-200 rounded-lg overflow-x-auto"
                            >
                                <table class="w-full min-w-[1100px]">
                                    <thead class="bg-blue-600 text-white">
                                        <tr>
                                            <th
                                                class="px-3 py-2 text-left text-xs font-semibold"
                                            >
                                                ORDER ID
                                            </th>

                                            <th
                                                class="px-3 py-2 text-left text-xs font-semibold"
                                            >
                                                SELLER
                                            </th>

                                            <th
                                                class="px-3 py-2 text-left text-xs font-semibold"
                                            >
                                                CUSTOMER NAME
                                            </th>

                                            <th
                                                class="px-3 py-2 text-left text-xs font-semibold"
                                            >
                                                SHIPPING DATE
                                            </th>

                                            <th
                                                class="px-3 py-2 text-left text-xs font-semibold"
                                            >
                                                TRACKING NUMBER
                                            </th>

                                            <th
                                                class="px-3 py-2 text-left text-xs font-semibold"
                                            >
                                                TOTAL PRICE
                                            </th>

                                            <th
                                                class="px-3 py-2 text-left text-xs font-semibold"
                                            >
                                                SHIPPING STATUS
                                            </th>

                                            <th
                                                class="px-3 py-2 text-left text-xs font-semibold min-w-[250px]"
                                            >
                                                STATUS NOTES *
                                            </th>

                                            <th
                                                class="px-3 py-2 text-left text-xs font-semibold"
                                            >
                                                ACTIONS
                                            </th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <!-- Empty State -->
                                        <tr
                                            v-if="
                                                reverseOrdersList.length === 0
                                            "
                                        >
                                            <td
                                                colspan="9"
                                                class="px-4 py-8 text-center text-gray-400 text-sm"
                                            >
                                                No delivered orders selected
                                            </td>
                                        </tr>

                                        <!-- Order Rows -->
                                        <tr
                                            v-for="(
                                                order, index
                                            ) in reverseOrdersList"
                                            :key="order.id"
                                            class="border-t border-gray-100 hover:bg-gray-50"
                                        >
                                            <!-- Order ID -->
                                            <td
                                                class="px-3 py-2 text-sm font-mono"
                                            >
                                                {{ order.id }}
                                            </td>

                                            <!-- Seller -->
                                            <td class="px-3 py-2 text-sm">
                                                {{
                                                    order.vendor?.name || "N/A"
                                                }}
                                            </td>

                                            <!-- Customer Name -->
                                            <td class="px-3 py-2 text-sm">
                                                {{
                                                    order.customer?.full_name ||
                                                    "N/A"
                                                }}
                                            </td>

                                            <!-- Shipping Date -->
                                            <td class="px-3 py-2 text-sm">
                                                {{
                                                    order.delivery_date?.split(
                                                        "T",
                                                    )[0] || "N/A"
                                                }}
                                            </td>

                                            <!-- Tracking Number -->
                                            <td
                                                class="px-3 py-2 text-sm font-mono"
                                            >
                                                {{
                                                    order.tracking_number ||
                                                    order.order_no
                                                }}
                                            </td>

                                            <!-- Total Price -->
                                            <td class="px-3 py-2 text-sm">
                                                KSH {{ order.total_price }}
                                            </td>

                                            <!-- Shipping Status -->
                                            <td class="px-3 py-2 text-sm">
                                                <span
                                                    class="px-2 py-0.5 bg-green-100 text-green-800 rounded text-xs"
                                                >
                                                    {{
                                                        order.latest_status
                                                            ?.name || "Unknown"
                                                    }}
                                                </span>
                                            </td>

                                            <!-- Status Notes -->
                                            <td class="px-3 py-2">
                                                <textarea
                                                    v-model="order.status_notes"
                                                    :disabled="reversing"
                                                    rows="2"
                                                    maxlength="1000"
                                                    placeholder="Enter reason for reversal..."
                                                    :class="[
                                                        'w-full rounded-lg px-3 py-2 text-sm resize-none border focus:ring-2 focus:ring-blue-500',
                                                        !order.status_notes?.trim()
                                                            ? 'border-red-300 bg-red-50'
                                                            : 'border-gray-300 bg-white',
                                                    ]"
                                                ></textarea>

                                                <span
                                                    v-if="
                                                        !order.status_notes?.trim()
                                                    "
                                                    class="text-xs text-red-500"
                                                >
                                                    Reversal reason is required
                                                </span>
                                            </td>

                                            <!-- Remove Order -->
                                            <td class="px-3 py-2">
                                                <button
                                                    @click="
                                                        removeReverseOrder(
                                                            index,
                                                        )
                                                    "
                                                    :disabled="reversing"
                                                    class="p-1 text-red-500 hover:bg-red-50 rounded disabled:opacity-50 disabled:cursor-not-allowed"
                                                    title="Remove"
                                                >
                                                    <svg
                                                        class="w-4 h-4"
                                                        fill="none"
                                                        stroke="currentColor"
                                                        viewBox="0 0 24 24"
                                                    >
                                                        <path
                                                            stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M6 18L18 6M6 6l12 12"
                                                        />
                                                    </svg>
                                                </button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <!-- Error Messages -->
                            <div
                                v-if="reverseScanError"
                                class="text-red-600 text-sm bg-red-50 border border-red-200 rounded-lg px-4 py-3 whitespace-pre-line"
                            >
                                {{ reverseScanError }}
                            </div>

                            <!-- Inventory Adjustment Notice -->
                            <div
                                class="bg-blue-50 border border-blue-200 rounded-lg p-4"
                            >
                                <h3 class="text-sm font-semibold text-blue-800">
                                    Inventory Adjustments
                                </h3>

                                <ul
                                    class="mt-2 text-sm text-blue-700 list-disc pl-5 space-y-1"
                                >
                                    <li>Committed stock will be increased.</li>
                                    <li>Delivered stock will be reduced.</li>
                                    <!-- <li>
                                        Available stock will remain unchanged.
                                    </li> -->
                                </ul>
                            </div>
                        </div>

                        <!-- Dialog Footer -->
                        <div
                            class="px-6 py-4 border-t border-gray-200 flex justify-end gap-3"
                        >
                            <button
                                @click="closeReverseDialog"
                                :disabled="reversing"
                                class="px-6 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-lg"
                            >
                                Cancel
                            </button>

                            <button
                                @click="reverseOrders"
                                :disabled="
                                    reverseOrdersList.length === 0 ||
                                    missingReverseNotes > 0 ||
                                    reverseScanning ||
                                    reversing
                                "
                                class="px-6 py-2 bg-red-600 hover:bg-red-700 disabled:opacity-50 disabled:cursor-not-allowed text-white text-sm font-medium rounded-lg flex items-center gap-2"
                            >
                                <span
                                    v-if="reversing"
                                    class="animate-spin rounded-full h-4 w-4 border-b-2 border-white"
                                ></span>

                                {{
                                    reversing
                                        ? "Reversing Orders..."
                                        : `Reverse Orders (${reverseOrdersList.length})`
                                }}
                            </button>
                        </div>
                    </div>
                </div>
            </Transition>
        </Teleport>

        <!-- Undispatch Orders Dialog -->
        <Teleport to="body">
            <Transition>
                <div
                    v-if="showUndispatchDialog"
                    class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
                >
                    <div
                        class="bg-white rounded-xl shadow-xl w-full max-w-7xl max-h-[90vh] flex flex-col overflow-hidden"
                    >
                        <!-- Header -->
                        <div
                            class="px-6 py-4 border-b border-gray-200 flex items-center justify-between"
                        >
                            <div>
                                <h2 class="text-lg font-bold text-gray-800">
                                    Undispatch Orders
                                </h2>

                                <p class="text-sm text-gray-500 mt-1">
                                    Stop active deliveries and arrange customer
                                    follow-up.
                                </p>
                            </div>

                            <button
                                @click="closeUndispatchDialog"
                                :disabled="undispatching || undispatchScanning"
                                class="text-gray-500 hover:text-red-600 text-2xl"
                            >
                                &times;
                            </button>
                        </div>

                        <!-- Body -->
                        <div
                            class="flex-1 min-h-0 overflow-y-auto p-6 space-y-5"
                        >
                            <!-- Warning -->
                            <div
                                class="bg-yellow-50 border border-yellow-200 rounded-lg p-4"
                            >
                                <h3
                                    class="text-sm font-semibold text-yellow-800"
                                >
                                    Undispatch Notice
                                </h3>

                                <p class="text-sm text-yellow-700 mt-1">
                                    Only orders with Awaiting Dispatch,
                                    Dispatched or In transit status can be
                                    undispatched. Every order must have a reason
                                    and status notes. Recall and new delivery
                                    dates are optional.
                                </p>
                            </div>

                            <!-- Status Transition -->
                            <div class="flex flex-wrap items-center gap-3">
                                <span
                                    v-for="status in eligibleUndispatchStatuses"
                                    :key="status"
                                    class="px-3 py-2 bg-blue-100 text-blue-700 rounded-lg text-sm font-semibold"
                                >
                                    {{ status }}
                                </span>

                                <span class="text-gray-500">&rarr;</span>

                                <span
                                    class="px-4 py-2 bg-orange-100 text-orange-700 rounded-lg text-sm font-semibold"
                                >
                                    Undispatched
                                </span>
                            </div>

                            <!-- Scan Mode -->
                            <div class="flex flex-wrap gap-2">
                                <button
                                    v-for="mode in [
                                        {
                                            value: 'one',
                                            label: 'Scan One by One',
                                        },
                                        { value: 'bulk', label: 'Bulk Input' },
                                    ]"
                                    :key="mode.value"
                                    @click="undispatchScanMode = mode.value"
                                    :disabled="
                                        undispatchScanning || undispatching
                                    "
                                    :class="[
                                        'px-4 py-1.5 rounded-full text-sm font-medium border',
                                        undispatchScanMode === mode.value
                                            ? 'bg-orange-100 border-orange-400 text-orange-700'
                                            : 'bg-white border-gray-300 text-gray-600',
                                    ]"
                                >
                                    {{ mode.label }}
                                </button>
                            </div>

                            <!-- Search Orders -->
                            <div>
                                <label
                                    class="block text-sm font-semibold text-orange-600 mb-2"
                                >
                                    SEARCH ORDERS BY TRACKING NUMBER
                                </label>

                                <div
                                    v-if="undispatchScanMode === 'one'"
                                    class="flex gap-2"
                                >
                                    <input
                                        v-model="undispatchScanInput"
                                        @keyup.enter="scanUndispatchOrder"
                                        :disabled="
                                            undispatchScanning || undispatching
                                        "
                                        type="text"
                                        placeholder="Scan or enter tracking number..."
                                        class="flex-1 min-w-0 border border-gray-300 rounded-lg px-3 py-2 text-sm"
                                    />

                                    <button
                                        @click="scanUndispatchOrder"
                                        :disabled="
                                            undispatchScanning || undispatching
                                        "
                                        class="px-4 py-2 bg-blue-600 text-white text-sm rounded-lg disabled:opacity-50"
                                    >
                                        Add
                                    </button>
                                </div>

                                <div v-else>
                                    <textarea
                                        v-model="undispatchBulkInput"
                                        :disabled="
                                            undispatchScanning || undispatching
                                        "
                                        rows="4"
                                        placeholder="Enter tracking numbers separated by commas or new lines..."
                                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm resize-none"
                                    ></textarea>

                                    <button
                                        @click="processUndispatchBulkInput"
                                        :disabled="
                                            undispatchScanning || undispatching
                                        "
                                        class="mt-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm disabled:opacity-50"
                                    >
                                        {{
                                            undispatchScanning
                                                ? "Processing..."
                                                : "Process"
                                        }}
                                    </button>
                                </div>
                            </div>

                            <!-- Common Undispatch Details -->
                            <div
                                class="bg-gray-50 border border-gray-200 rounded-lg p-4 space-y-3"
                            >
                                <h3 class="text-sm font-semibold text-gray-700">
                                    COMMON UNDISPATCH DETAILS (OPTIONAL)
                                </h3>

                                <div
                                    class="grid grid-cols-1 md:grid-cols-3 gap-3"
                                >
                                    <div>
                                        <label
                                            class="block text-xs font-semibold text-gray-600 mb-1"
                                        >
                                            Undispatch Reason
                                        </label>

                                        <select
                                            v-model="commonUndispatchReason"
                                            :disabled="
                                                undispatching ||
                                                undispatchScanning
                                            "
                                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm"
                                        >
                                            <option value="">
                                                Select reason
                                            </option>

                                            <option
                                                v-for="reason in undispatchReasons"
                                                :key="reason"
                                                :value="reason"
                                            >
                                                {{ reason }}
                                            </option>
                                        </select>
                                    </div>

                                    <div>
                                        <label
                                            class="block text-xs font-semibold text-gray-600 mb-1"
                                        >
                                            Recall Date (Optional)
                                        </label>

                                        <input
                                            v-model="commonRecallDate"
                                            :min="today"
                                            :disabled="
                                                undispatching ||
                                                undispatchScanning
                                            "
                                            type="date"
                                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm"
                                        />
                                    </div>

                                    <div>
                                        <label
                                            class="block text-xs font-semibold text-gray-600 mb-1"
                                        >
                                            New Delivery Date (Optional)
                                        </label>

                                        <input
                                            v-model="commonDeliveryDate"
                                            :min="today"
                                            :disabled="
                                                undispatching ||
                                                undispatchScanning
                                            "
                                            type="date"
                                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm"
                                        />
                                    </div>
                                </div>

                                <textarea
                                    v-model="commonUndispatchNotes"
                                    :disabled="
                                        undispatching || undispatchScanning
                                    "
                                    rows="2"
                                    maxlength="1000"
                                    placeholder="Enter common status notes..."
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm resize-none"
                                ></textarea>

                                <button
                                    @click="applyCommonUndispatchDetails"
                                    :disabled="
                                        !undispatchOrdersList.length ||
                                        undispatching ||
                                        undispatchScanning
                                    "
                                    class="px-4 py-2 bg-gray-700 hover:bg-gray-800 text-white rounded-lg text-sm disabled:opacity-50"
                                >
                                    Apply to All Orders
                                </button>
                            </div>

                            <!-- Summary -->
                            <div class="flex justify-between items-center">
                                <span
                                    class="text-sm font-semibold text-gray-700"
                                >
                                    Selected Orders:
                                    {{ undispatchOrdersList.length }}
                                </span>

                                <span
                                    v-if="missingUndispatchDetails > 0"
                                    class="text-sm text-red-600"
                                >
                                    {{ missingUndispatchDetails }} orders
                                    missing required details
                                </span>
                            </div>

                            <!-- Orders Table -->
                            <div
                                class="border border-gray-200 rounded-lg overflow-x-auto"
                            >
                                <table class="w-full min-w-[1600px]">
                                    <thead class="bg-blue-600 text-white">
                                        <tr>
                                            <th
                                                v-for="heading in [
                                                    'ORDER NO',
                                                    'SELLER',
                                                    'CUSTOMER',
                                                    'DELIVERY AGENT',
                                                    'CURRENT STATUS',
                                                    'TOTAL PRICE',
                                                    'UNDISPATCH REASON *',
                                                    'STATUS NOTES *',
                                                    'RECALL DATE',
                                                    'NEW DELIVERY DATE',
                                                    'ACTIONS',
                                                ]"
                                                :key="heading"
                                                class="px-3 py-3 text-left text-xs font-semibold"
                                            >
                                                {{ heading }}
                                            </th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <!-- Empty State -->
                                        <tr v-if="!undispatchOrdersList.length">
                                            <td
                                                colspan="11"
                                                class="px-4 py-8 text-center text-gray-400 text-sm"
                                            >
                                                No orders selected for
                                                undispatch
                                            </td>
                                        </tr>

                                        <!-- Orders -->
                                        <tr
                                            v-for="(
                                                order, index
                                            ) in undispatchOrdersList"
                                            :key="order.id"
                                            class="border-t border-gray-100 hover:bg-gray-50"
                                        >
                                            <td
                                                class="px-3 py-2 text-sm font-mono"
                                            >
                                                {{ order.order_no }}

                                                <div
                                                    class="text-xs text-gray-500"
                                                >
                                                    {{
                                                        order.tracking_no || ""
                                                    }}
                                                </div>
                                            </td>

                                            <td class="px-3 py-2 text-sm">
                                                {{
                                                    order.vendor?.name || "N/A"
                                                }}
                                            </td>

                                            <td class="px-3 py-2 text-sm">
                                                {{
                                                    order.customer?.full_name ||
                                                    "N/A"
                                                }}

                                                <div
                                                    class="text-xs text-gray-500"
                                                >
                                                    {{ order.customer?.phone }}
                                                </div>
                                            </td>

                                            <!-- Latest Delivery Agent -->
                                            <td class="px-3 py-2 text-sm">
                                                {{
                                                    getLatestDeliveryAgent(
                                                        order,
                                                    )?.name || "Unassigned"
                                                }}

                                                <div
                                                    class="text-xs text-gray-500"
                                                >
                                                    {{
                                                        getLatestDeliveryAgent(
                                                            order,
                                                        )?.phone_number
                                                    }}
                                                </div>
                                            </td>

                                            <!-- Current Status -->
                                            <td class="px-3 py-2">
                                                <span
                                                    class="px-2 py-1 bg-blue-100 text-blue-700 rounded text-xs whitespace-nowrap"
                                                >
                                                    {{
                                                        getUndispatchOrderStatus(
                                                            order,
                                                        )
                                                    }}
                                                </span>
                                            </td>

                                            <td
                                                class="px-3 py-2 text-sm whitespace-nowrap"
                                            >
                                                {{ order.currency || "KSH" }}
                                                {{ order.total_price }}
                                            </td>

                                            <!-- Mandatory Reason -->
                                            <td class="px-3 py-2 min-w-[210px]">
                                                <select
                                                    v-model="
                                                        order.undispatch_reason
                                                    "
                                                    :disabled="
                                                        undispatching ||
                                                        undispatchScanning
                                                    "
                                                    :class="[
                                                        'w-full border rounded-lg px-2 py-2 text-sm',
                                                        !order.undispatch_reason
                                                            ? 'border-red-300 bg-red-50'
                                                            : 'border-gray-300 bg-white',
                                                    ]"
                                                >
                                                    <option value="">
                                                        Select reason
                                                    </option>

                                                    <option
                                                        v-for="reason in undispatchReasons"
                                                        :key="reason"
                                                        :value="reason"
                                                    >
                                                        {{ reason }}
                                                    </option>
                                                </select>
                                            </td>

                                            <!-- Mandatory Status Notes -->
                                            <td class="px-3 py-2 min-w-[250px]">
                                                <textarea
                                                    v-model="order.status_notes"
                                                    :disabled="
                                                        undispatching ||
                                                        undispatchScanning
                                                    "
                                                    rows="2"
                                                    maxlength="1000"
                                                    placeholder="Explain why the order is being undispatched..."
                                                    :class="[
                                                        'w-full border rounded-lg px-3 py-2 text-sm resize-none',
                                                        !order.status_notes?.trim()
                                                            ? 'border-red-300 bg-red-50'
                                                            : 'border-gray-300 bg-white',
                                                    ]"
                                                ></textarea>
                                            </td>

                                            <!-- Optional Recall Date -->
                                            <td class="px-3 py-2 min-w-[155px]">
                                                <input
                                                    v-model="
                                                        order.new_recall_date
                                                    "
                                                    :min="today"
                                                    :disabled="
                                                        undispatching ||
                                                        undispatchScanning
                                                    "
                                                    type="date"
                                                    class="w-full border border-gray-300 rounded-lg px-2 py-2 text-sm"
                                                />
                                            </td>

                                            <!-- Optional Delivery Date -->
                                            <td class="px-3 py-2 min-w-[155px]">
                                                <input
                                                    v-model="
                                                        order.new_delivery_date
                                                    "
                                                    :min="today"
                                                    :disabled="
                                                        undispatching ||
                                                        undispatchScanning
                                                    "
                                                    type="date"
                                                    class="w-full border border-gray-300 rounded-lg px-2 py-2 text-sm"
                                                />

                                                <div
                                                    class="text-xs text-gray-500 mt-1"
                                                >
                                                    Previous:
                                                    {{
                                                        order.delivery_date?.split(
                                                            "T",
                                                        )[0] || "N/A"
                                                    }}
                                                </div>
                                            </td>

                                            <!-- Remove Order -->
                                            <td class="px-3 py-2">
                                                <button
                                                    @click="
                                                        removeUndispatchOrder(
                                                            index,
                                                        )
                                                    "
                                                    :disabled="
                                                        undispatching ||
                                                        undispatchScanning
                                                    "
                                                    class="px-2 py-1 text-red-600 hover:bg-red-50 rounded text-sm"
                                                >
                                                    Remove
                                                </button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <!-- Errors -->
                            <div
                                v-if="undispatchScanError"
                                class="text-red-600 text-sm bg-red-50 border border-red-200 rounded-lg px-4 py-3 whitespace-pre-line"
                            >
                                {{ undispatchScanError }}
                            </div>

                            <!-- Inventory Notice -->
                            <div
                                class="bg-blue-50 border border-blue-200 rounded-lg p-4"
                            >
                                <h3 class="text-sm font-semibold text-blue-800">
                                    Inventory Adjustments
                                </h3>

                                <ul
                                    class="mt-2 text-sm text-blue-700 list-disc pl-5 space-y-1"
                                >
                                    <li>
                                        Current stock increases upon eligible
                                        stock release.
                                    </li>
                                    <li>Committed stock will be reduced.</li>
                                    <li>Delivered stock remains unchanged.</li>
                                    <li>
                                        Stock must be physically available
                                        before release.
                                    </li>
                                    <li>
                                        Non-warehousing merchants will not have
                                        stock adjustments.
                                    </li>
                                    <li>
                                        The active delivery assignment will be
                                        closed.
                                    </li>
                                </ul>
                            </div>

                            <!-- Follow-up Notice -->
                            <div
                                class="bg-green-50 border border-green-200 rounded-lg p-4"
                            >
                                <h3
                                    class="text-sm font-semibold text-green-800"
                                >
                                    Customer Follow-up
                                </h3>

                                <ul
                                    class="mt-2 text-sm text-green-700 list-disc pl-5 space-y-1"
                                >
                                    <li>
                                        Recall date indicates when the customer
                                        should be contacted again.
                                    </li>
                                    <li>
                                        Delivery date indicates the next
                                        proposed delivery date.
                                    </li>
                                    <li>Both dates are optional.</li>
                                    <li>
                                        Orders remain Undispatched until
                                        processed again.
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <!-- Footer -->
                        <div
                            class="px-6 py-4 border-t border-gray-200 flex justify-end gap-3"
                        >
                            <button
                                @click="closeUndispatchDialog"
                                :disabled="undispatching || undispatchScanning"
                                class="px-6 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm rounded-lg"
                            >
                                Cancel
                            </button>

                            <button
                                @click="undispatchOrders"
                                :disabled="
                                    !undispatchOrdersList.length ||
                                    missingUndispatchDetails > 0 ||
                                    undispatchScanning ||
                                    undispatching
                                "
                                class="px-6 py-2 bg-orange-600 hover:bg-orange-700 disabled:opacity-50 disabled:cursor-not-allowed text-white text-sm font-medium rounded-lg flex items-center gap-2"
                            >
                                <span
                                    v-if="undispatching"
                                    class="animate-spin rounded-full h-4 w-4 border-b-2 border-white"
                                ></span>

                                {{
                                    undispatching
                                        ? "Undispatching Orders..."
                                        : `Undispatch Orders (${undispatchOrdersList.length})`
                                }}
                            </button>
                        </div>
                    </div>
                </div>
            </Transition>
        </Teleport>

        <!-- Bulk Return Orders Dialog -->
        <Teleport to="body">
            <Transition>
                <div
                    v-if="showReturnDialog"
                    class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
                >
                    <div
                        class="bg-white rounded-xl shadow-xl w-full max-w-7xl max-h-[90vh] flex flex-col overflow-hidden"
                    >
                        <!-- Header -->
                        <div
                            class="px-6 py-4 border-b border-gray-200 flex items-center justify-between"
                        >
                            <div>
                                <h2 class="text-lg font-bold text-gray-800">
                                    Return Orders
                                </h2>

                                <p class="text-sm text-gray-500 mt-1">
                                    Process returned orders and update
                                    inventory.
                                </p>
                            </div>

                            <button
                                @click="closeReturnDialog"
                                :disabled="returning || returnScanning"
                                class="text-gray-500 hover:text-red-600 text-2xl disabled:opacity-50"
                            >
                                &times;
                            </button>
                        </div>

                        <!-- Body -->
                        <div
                            class="flex-1 min-h-0 overflow-y-auto p-6 space-y-5"
                        >
                            <!-- Return Notice -->
                            <div
                                class="bg-yellow-50 border border-yellow-200 rounded-lg p-4"
                            >
                                <h3
                                    class="text-sm font-semibold text-yellow-800"
                                >
                                    Return Notice
                                </h3>

                                <p class="text-sm text-yellow-700 mt-1">
                                    Only orders with In transit, Awaiting Return
                                    or Return Received status can be returned.
                                    Every order must have a return reason.
                                    Ensure products have been physically
                                    received before processing the return.
                                </p>
                            </div>

                            <!-- Status Transition -->
                            <div class="flex flex-wrap items-center gap-3">
                                <span
                                    v-for="status in eligibleReturnStatuses"
                                    :key="status"
                                    class="px-3 py-2 bg-blue-100 text-blue-700 rounded-lg text-sm font-semibold"
                                >
                                    {{ status }}
                                </span>

                                <span class="text-gray-500">&rarr;</span>

                                <span
                                    class="px-4 py-2 bg-red-100 text-red-700 rounded-lg text-sm font-semibold"
                                >
                                    Returned
                                </span>
                            </div>

                            <!-- Scan Mode -->
                            <div class="flex flex-wrap gap-2">
                                <button
                                    v-for="mode in [
                                        {
                                            value: 'one',
                                            label: 'Scan One by One',
                                        },
                                        {
                                            value: 'bulk',
                                            label: 'Bulk Input',
                                        },
                                    ]"
                                    :key="mode.value"
                                    @click="returnScanMode = mode.value"
                                    :disabled="returnScanning || returning"
                                    :class="[
                                        'px-4 py-1.5 rounded-full text-sm font-medium border',
                                        returnScanMode === mode.value
                                            ? 'bg-red-100 border-red-400 text-red-700'
                                            : 'bg-white border-gray-300 text-gray-600',
                                    ]"
                                >
                                    {{ mode.label }}
                                </button>
                            </div>

                            <!-- Search Orders -->
                            <div>
                                <label
                                    class="block text-sm font-semibold text-red-600 mb-2"
                                >
                                    SEARCH ORDERS BY TRACKING NUMBER
                                </label>

                                <!-- Individual Scanning -->
                                <div
                                    v-if="returnScanMode === 'one'"
                                    class="flex gap-2"
                                >
                                    <input
                                        v-model="returnScanInput"
                                        @keyup.enter="scanReturnOrder"
                                        :disabled="returnScanning || returning"
                                        type="text"
                                        placeholder="Scan or enter tracking number..."
                                        class="flex-1 min-w-0 border border-gray-300 rounded-lg px-3 py-2 text-sm"
                                    />

                                    <button
                                        @click="scanReturnOrder"
                                        :disabled="returnScanning || returning"
                                        class="px-4 py-2 bg-blue-600 text-white text-sm rounded-lg disabled:opacity-50"
                                    >
                                        {{
                                            returnScanning
                                                ? "Scanning..."
                                                : "Add"
                                        }}
                                    </button>
                                </div>

                                <!-- Bulk Scanning -->
                                <div v-else>
                                    <textarea
                                        v-model="returnBulkInput"
                                        :disabled="returnScanning || returning"
                                        rows="4"
                                        placeholder="Enter tracking numbers separated by commas or new lines..."
                                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm resize-none"
                                    ></textarea>

                                    <button
                                        @click="processReturnBulkInput"
                                        :disabled="returnScanning || returning"
                                        class="mt-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm disabled:opacity-50"
                                    >
                                        {{
                                            returnScanning
                                                ? "Processing..."
                                                : "Process"
                                        }}
                                    </button>
                                </div>
                            </div>

                            <!-- Common Return Notes -->
                            <div
                                class="bg-gray-50 border border-gray-200 rounded-lg p-4 space-y-3"
                            >
                                <h3 class="text-sm font-semibold text-gray-700">
                                    COMMON RETURN DETAILS (OPTIONAL)
                                </h3>

                                <textarea
                                    v-model="commonReturnNotes"
                                    :disabled="returning || returnScanning"
                                    rows="2"
                                    maxlength="1000"
                                    placeholder="Enter a common return reason for all selected orders..."
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm resize-none"
                                ></textarea>

                                <button
                                    @click="applyCommonReturnDetails"
                                    :disabled="
                                        !returnOrdersList.length ||
                                        !commonReturnNotes.trim() ||
                                        returning ||
                                        returnScanning
                                    "
                                    class="px-4 py-2 bg-gray-700 hover:bg-gray-800 text-white rounded-lg text-sm disabled:opacity-50"
                                >
                                    Apply to All Orders
                                </button>
                            </div>

                            <!-- Summary -->
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                <div
                                    class="bg-blue-50 border border-blue-200 rounded-lg p-3"
                                >
                                    <p
                                        class="text-xs font-semibold text-blue-600"
                                    >
                                        SELECTED ORDERS
                                    </p>

                                    <p class="text-xl font-bold text-blue-800">
                                        {{ returnOrdersList.length }}
                                    </p>
                                </div>

                                <div
                                    class="bg-green-50 border border-green-200 rounded-lg p-3"
                                >
                                    <p
                                        class="text-xs font-semibold text-green-600"
                                    >
                                        READY TO RETURN
                                    </p>

                                    <p class="text-xl font-bold text-green-800">
                                        {{
                                            returnOrdersList.length -
                                            missingReturnNotes
                                        }}
                                    </p>
                                </div>

                                <div
                                    class="bg-red-50 border border-red-200 rounded-lg p-3"
                                >
                                    <p
                                        class="text-xs font-semibold text-red-600"
                                    >
                                        MISSING RETURN NOTES
                                    </p>

                                    <p class="text-xl font-bold text-red-800">
                                        {{ missingReturnNotes }}
                                    </p>
                                </div>
                            </div>

                            <!-- Orders Table -->
                            <div
                                class="border border-gray-200 rounded-lg overflow-x-auto"
                            >
                                <table class="w-full min-w-[1200px]">
                                    <thead class="bg-blue-600 text-white">
                                        <tr>
                                            <th
                                                v-for="heading in [
                                                    'ORDER NO',
                                                    'SELLER',
                                                    'CUSTOMER',
                                                    'DELIVERY AGENT',
                                                    'CURRENT STATUS',
                                                    'TOTAL PRICE',
                                                    'RETURN NOTES *',
                                                    'ACTIONS',
                                                ]"
                                                :key="heading"
                                                class="px-3 py-3 text-left text-xs font-semibold"
                                            >
                                                {{ heading }}
                                            </th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <!-- Empty State -->
                                        <tr v-if="!returnOrdersList.length">
                                            <td
                                                colspan="8"
                                                class="px-4 py-8 text-center text-gray-400 text-sm"
                                            >
                                                No orders selected for return
                                            </td>
                                        </tr>

                                        <!-- Selected Orders -->
                                        <tr
                                            v-for="(
                                                order, index
                                            ) in returnOrdersList"
                                            :key="order.id"
                                            class="border-t border-gray-100 hover:bg-gray-50"
                                        >
                                            <!-- Order Number -->
                                            <td
                                                class="px-3 py-2 text-sm font-mono"
                                            >
                                                {{ order.order_no }}

                                                <div
                                                    class="text-xs text-gray-500"
                                                >
                                                    {{
                                                        order.tracking_no || ""
                                                    }}
                                                </div>
                                            </td>

                                            <!-- Seller -->
                                            <td class="px-3 py-2 text-sm">
                                                {{
                                                    order.vendor?.name || "N/A"
                                                }}
                                            </td>

                                            <!-- Customer -->
                                            <td class="px-3 py-2 text-sm">
                                                {{
                                                    order.customer?.full_name ||
                                                    "N/A"
                                                }}

                                                <div
                                                    class="text-xs text-gray-500"
                                                >
                                                    {{ order.customer?.phone }}
                                                </div>
                                            </td>

                                            <!-- Latest Delivery Agent -->
                                            <td class="px-3 py-2 text-sm">
                                                {{
                                                    getLatestDeliveryAgent(
                                                        order,
                                                    )?.name || "Unassigned"
                                                }}

                                                <div
                                                    class="text-xs text-gray-500"
                                                >
                                                    {{
                                                        getLatestDeliveryAgent(
                                                            order,
                                                        )?.phone_number
                                                    }}
                                                </div>
                                            </td>

                                            <!-- Current Status -->
                                            <td class="px-3 py-2">
                                                <span
                                                    :class="[
                                                        'px-2 py-1 rounded text-xs whitespace-nowrap',
                                                        canReturnOrder(order)
                                                            ? 'bg-blue-100 text-blue-700'
                                                            : 'bg-red-100 text-red-700',
                                                    ]"
                                                >
                                                    {{
                                                        getReturnOrderStatus(
                                                            order,
                                                        )
                                                    }}
                                                </span>
                                            </td>

                                            <!-- Total Price -->
                                            <td
                                                class="px-3 py-2 text-sm whitespace-nowrap"
                                            >
                                                {{ order.currency || "KSH" }}
                                                {{ order.total_price }}
                                            </td>

                                            <!-- Return Notes -->
                                            <td class="px-3 py-2 min-w-[300px]">
                                                <textarea
                                                    v-model="order.status_notes"
                                                    :disabled="
                                                        returning ||
                                                        returnScanning
                                                    "
                                                    rows="2"
                                                    maxlength="1000"
                                                    placeholder="Explain why the order is being returned..."
                                                    :class="[
                                                        'w-full border rounded-lg px-3 py-2 text-sm resize-none',
                                                        !order.status_notes?.trim()
                                                            ? 'border-red-300 bg-red-50'
                                                            : 'border-gray-300 bg-white',
                                                    ]"
                                                ></textarea>
                                            </td>

                                            <!-- Remove Order -->
                                            <td class="px-3 py-2">
                                                <button
                                                    @click="
                                                        removeReturnOrder(index)
                                                    "
                                                    :disabled="
                                                        returning ||
                                                        returnScanning
                                                    "
                                                    class="px-2 py-1 text-red-600 hover:bg-red-50 rounded text-sm"
                                                >
                                                    Remove
                                                </button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <!-- Errors -->
                            <div
                                v-if="returnScanError"
                                class="text-red-600 text-sm bg-red-50 border border-red-200 rounded-lg px-4 py-3 whitespace-pre-line"
                            >
                                {{ returnScanError }}
                            </div>

                            <!-- Inventory Notice -->
                            <div
                                class="bg-blue-50 border border-blue-200 rounded-lg p-4"
                            >
                                <h3 class="text-sm font-semibold text-blue-800">
                                    Inventory Adjustments
                                </h3>

                                <ul
                                    class="mt-2 text-sm text-blue-700 list-disc pl-5 space-y-1"
                                >
                                    <li>
                                        Inventory adjustments are handled
                                        automatically by the system.
                                    </li>

                                    <li>
                                        Stock adjustments depend on the previous
                                        order status.
                                    </li>

                                    <li>
                                        Products must be physically received
                                        before processing a return.
                                    </li>

                                    <li>
                                        Non-warehousing merchants do not require
                                        inventory adjustments.
                                    </li>
                                </ul>
                            </div>

                            <!-- Final Confirmation Notice -->
                            <div
                                class="bg-red-50 border border-red-200 rounded-lg p-4"
                            >
                                <h3 class="text-sm font-semibold text-red-800">
                                    Important
                                </h3>

                                <p class="text-sm text-red-700 mt-1">
                                    All successfully processed orders will be
                                    moved to Returned status. Verify the orders
                                    and their physical products before
                                    proceeding.
                                </p>
                            </div>
                        </div>

                        <!-- Footer -->
                        <div
                            class="px-6 py-4 border-t border-gray-200 flex justify-end gap-3"
                        >
                            <button
                                @click="closeReturnDialog"
                                :disabled="returning || returnScanning"
                                class="px-6 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm rounded-lg disabled:opacity-50"
                            >
                                Cancel
                            </button>

                            <button
                                @click="returnOrders"
                                :disabled="
                                    !returnOrdersList.length ||
                                    missingReturnNotes > 0 ||
                                    returnScanning ||
                                    returning
                                "
                                class="px-6 py-2 bg-red-600 hover:bg-red-700 disabled:opacity-50 disabled:cursor-not-allowed text-white text-sm font-medium rounded-lg flex items-center gap-2"
                            >
                                <span
                                    v-if="returning"
                                    class="animate-spin rounded-full h-4 w-4 border-b-2 border-white"
                                ></span>

                                {{
                                    returning
                                        ? "Returning Orders..."
                                        : `Return Orders (${returnOrdersList.length})`
                                }}
                            </button>
                        </div>
                    </div>
                </div>
            </Transition>
        </Teleport>
    </AppLayout>
</template>

<script setup>
import { ref, computed, onMounted } from "vue";
import AppLayout from "@/Layouts/AppLayout.vue";
import axios from "axios";

import { notify } from "@/utils/toast";

// ─── State ──────────────────────────────────────────────────────────────────
const dialogOpen = ref(false);
const scanMode = ref("one");
const scanInput = ref("");
const bulkInput = ref("");
const scanError = ref("");
const dispatching = ref(false);

const scannedOrders = ref([]);

const form = ref({
    // cityFrom: "",
    // zoneFrom: "",
    cityTo: "",
    zoneTo: "",
    deliveryMan: "",
    courrier: "",
});

// ─── Dropdown Options (populate from your store or API) ─────────────────────
const cityOptions = ref([]);
const zoneFromOptions = ref([]);
const zoneToOptions = ref([]);
const riderOptions = ref([]);
const courrierOptions = ref([]);

const pagination = ref({ from: 1, to: 25, total: 0 });

// new codeds

// ======================================================
// BULK RETURN ORDERS
// ======================================================

// Dialog state
const showReturnDialog = ref(false);
const returning = ref(false);
const returnScanning = ref(false);

// Scanning state
const returnScanMode = ref("one");
const returnScanInput = ref("");
const returnBulkInput = ref("");
const returnScanError = ref("");

// Selected orders
const returnOrdersList = ref([]);

// Common return details
const commonReturnNotes = ref("");

// Maximum orders per request
const maxReturnOrders = 100;

// ======================================================
// CHECK IF ORDER CAN BE RETURNED
// ======================================================

// ======================================================
// ELIGIBLE RETURN STATUSES
// ======================================================

const eligibleReturnStatuses = [
    "awaiting return",
    "return received",
    "in transit",
];

// ======================================================
// GET CURRENT ORDER STATUS
// ======================================================

const getReturnOrderStatus = (order) => {
    return order?.latest_status?.name || "Unknown";
};

// ======================================================
// CHECK IF ORDER CAN BE RETURNED
// ======================================================

const canReturnOrder = (order) => {
    const currentStatus = getReturnOrderStatus(order).trim().toLowerCase();

    return eligibleReturnStatuses.includes(currentStatus);
};

// ======================================================
// COMPUTED VALIDATIONS
// ======================================================

const missingReturnNotes = computed(() => {
    return returnOrdersList.value.filter((order) => !order.status_notes?.trim())
        .length;
});

const invalidReturnOrders = computed(() => {
    return returnOrdersList.value.filter((order) => !canReturnOrder(order));
});

const readyReturnOrders = computed(() => {
    return returnOrdersList.value.filter(
        (order) => canReturnOrder(order) && order.status_notes?.trim(),
    ).length;
});

// ======================================================
// RESET RETURN DIALOG
// ======================================================

const resetReturnDialog = () => {
    returnScanMode.value = "one";
    returnScanInput.value = "";
    returnBulkInput.value = "";
    returnScanError.value = "";
    commonReturnNotes.value = "";
    returnOrdersList.value = [];
};

// ======================================================
// OPEN RETURN DIALOG
// ======================================================

const openReturnDialog = () => {
    if (returning.value || returnScanning.value) return;

    resetReturnDialog();

    showReturnDialog.value = true;
};

// ======================================================
// CLOSE RETURN DIALOG
// ======================================================

const closeReturnDialog = () => {
    if (returning.value || returnScanning.value) return;

    showReturnDialog.value = false;

    resetReturnDialog();
};

// ======================================================
// FETCH ORDER BY TRACKING NUMBER
// ======================================================

const fetchReturnOrder = async (trackingNumber) => {
    const { data } = await axios.get("/api/v1/orders/bulk-return/search", {
        params: {
            tracking_no: trackingNumber.trim(),
        },
    });

    if (!data.success || !data.data?.id) {
        throw new Error(data.message || "Unable to retrieve order.");
    }

    return data.data;
};

// ======================================================
// ADD ORDER TO RETURN LIST
// ======================================================

const addReturnOrder = (order) => {
    if (!order?.id) {
        returnScanError.value = "Invalid order.";

        return false;
    }

    // Check eligible status
    if (!canReturnOrder(order)) {
        returnScanError.value =
            `Order ${order.order_no} cannot be returned. ` +
            `Current status: ${getReturnOrderStatus(order)}.`;

        return false;
    }

    // Prevent duplicate orders
    const exists = returnOrdersList.value.some(
        (item) => String(item.id) === String(order.id),
    );

    if (exists) {
        returnScanError.value = `Order ${order.order_no} is already selected.`;

        return false;
    }

    // Check maximum allowed orders
    if (returnOrdersList.value.length >= maxReturnOrders) {
        returnScanError.value =
            `A maximum of ${maxReturnOrders} orders ` +
            "can be returned at once.";

        return false;
    }

    // Add order
    returnOrdersList.value.push({
        ...order,
        status_notes: commonReturnNotes.value.trim(),
    });

    return true;
};

// ======================================================
// SCAN INDIVIDUAL ORDER
// ======================================================

const scanReturnOrder = async () => {
    if (returnScanning.value || returning.value) return;

    returnScanError.value = "";

    const trackingNumber = returnScanInput.value.trim();

    if (!trackingNumber) {
        returnScanError.value = "Please enter or scan a tracking number.";

        return;
    }

    if (returnOrdersList.value.length >= maxReturnOrders) {
        returnScanError.value = `Maximum of ${maxReturnOrders} orders reached.`;

        return;
    }

    returnScanning.value = true;

    try {
        const order = await fetchReturnOrder(trackingNumber);

        const added = addReturnOrder(order);

        if (added) {
            returnScanInput.value = "";
        }
    } catch (error) {
        returnScanError.value =
            error.response?.data?.message ||
            error.message ||
            `Unable to find order ${trackingNumber}.`;
    } finally {
        returnScanning.value = false;
    }
};

// ======================================================
// PROCESS BULK TRACKING NUMBERS
// ======================================================

const processReturnBulkInput = async () => {
    if (returnScanning.value || returning.value) return;

    returnScanError.value = "";

    const trackingNumbers = [
        ...new Set(
            returnBulkInput.value
                .split(/[\s,;]+/)
                .map((number) => number.trim())
                .filter(Boolean),
        ),
    ];

    if (!trackingNumbers.length) {
        returnScanError.value = "Please enter at least one tracking number.";

        return;
    }

    if (returnOrdersList.value.length >= maxReturnOrders) {
        returnScanError.value = `Maximum of ${maxReturnOrders} orders reached.`;

        return;
    }

    returnScanning.value = true;

    const errors = [];
    const failedTrackingNumbers = [];

    let addedCount = 0;

    try {
        for (const trackingNumber of trackingNumbers) {
            // Prevent exceeding maximum batch size
            if (returnOrdersList.value.length >= maxReturnOrders) {
                errors.push(`${trackingNumber}: Maximum order limit reached.`);

                failedTrackingNumbers.push(trackingNumber);

                continue;
            }

            try {
                const order = await fetchReturnOrder(trackingNumber);

                returnScanError.value = "";

                const added = addReturnOrder(order);

                if (added) {
                    addedCount++;
                } else {
                    errors.push(`${trackingNumber}: ${returnScanError.value}`);

                    failedTrackingNumbers.push(trackingNumber);
                }
            } catch (error) {
                errors.push(
                    `${trackingNumber}: ${
                        error.response?.data?.message ||
                        error.message ||
                        "Order not found."
                    }`,
                );

                failedTrackingNumbers.push(trackingNumber);
            }
        }

        // Retain failed tracking numbers for review
        returnBulkInput.value = failedTrackingNumbers.join("\n");

        returnScanError.value = errors.join("\n");

        if (addedCount > 0) {
            notify.success(`${addedCount} order(s) added successfully.`);
        }
    } finally {
        returnScanning.value = false;
    }
};

// ======================================================
// APPLY COMMON RETURN DETAILS
// ======================================================

const applyCommonReturnDetails = () => {
    if (returning.value || returnScanning.value) return;

    const notes = commonReturnNotes.value.trim();

    if (!notes) {
        returnScanError.value = "Please enter common return notes.";

        return;
    }

    if (notes.length > 1000) {
        returnScanError.value = "Return notes cannot exceed 1000 characters.";

        return;
    }

    if (!returnOrdersList.value.length) {
        returnScanError.value = "Please select at least one order.";

        return;
    }

    returnOrdersList.value.forEach((order) => {
        order.status_notes = notes;
    });

    returnScanError.value = "";

    notify.success(
        `Return notes applied to ${returnOrdersList.value.length} order(s).`,
    );
};

// ======================================================
// REMOVE ORDER FROM RETURN LIST
// ======================================================

const removeReturnOrder = (index) => {
    if (returning.value || returnScanning.value) return;

    returnOrdersList.value.splice(index, 1);

    returnScanError.value = "";
};

// ======================================================
// SUBMIT BULK RETURN ORDERS
// ======================================================

const returnOrders = async () => {
    if (returning.value || returnScanning.value) return;

    returnScanError.value = "";

    // Validate selected orders
    if (!returnOrdersList.value.length) {
        returnScanError.value = "Please select at least one order.";

        return;
    }

    // Validate maximum batch size
    if (returnOrdersList.value.length > maxReturnOrders) {
        returnScanError.value =
            `A maximum of ${maxReturnOrders} orders ` +
            "can be returned at once.";

        return;
    }

    // Validate mandatory return notes
    if (missingReturnNotes.value > 0) {
        returnScanError.value =
            `Please provide return notes for all orders. ` +
            `${missingReturnNotes.value} order(s) are missing notes.`;

        return;
    }

    // Validate notes length
    const excessiveNotes = returnOrdersList.value.some(
        (order) => order.status_notes.trim().length > 1000,
    );

    if (excessiveNotes) {
        returnScanError.value = "Return notes cannot exceed 1000 characters.";

        return;
    }

    // Validate eligible statuses
    if (invalidReturnOrders.value.length > 0) {
        returnScanError.value =
            "Only In transit, Awaiting Return and " +
            "Return Received orders can be returned.";

        return;
    }

    // Confirm operation
    const confirmed = window.confirm(
        `Are you sure you want to return ` +
            `${returnOrdersList.value.length} order(s)?\n\n` +
            `Confirm that all products have been physically received.\n\n` +
            `The system will automatically process applicable inventory adjustments.`,
    );

    if (!confirmed) return;

    returning.value = true;

    let shouldClose = false;
    let successMessage = "";
    let errorMessage = "";

    try {
        const payload = {
            orders: returnOrdersList.value.map((order) => ({
                order_id: order.id,
                status_notes: order.status_notes.trim(),
            })),
        };

        const { data } = await axios.post(
            "/api/v1/orders/bulk-return",
            payload,
        );

        const successfulOrders = data.successful_orders ?? [];

        const failedOrders = data.failed_orders ?? [];

        const successCount = Number(data.count ?? successfulOrders.length);

        // Get successfully returned order IDs
        const successfulIds = new Set(
            successfulOrders.map((order) => String(order.order_id)),
        );

        // Remove successfully processed orders
        returnOrdersList.value = returnOrdersList.value.filter(
            (order) => !successfulIds.has(String(order.id)),
        );

        // Handle successful returns
        if (successCount > 0) {
            successMessage = `${successCount} order(s) returned successfully.`;

            // Refresh parent orders list
            emit("order-saved");
        }

        // Handle failed orders
        if (failedOrders.length > 0) {
            errorMessage = failedOrders
                .map((order) => {
                    const selectedOrder = returnOrdersList.value.find(
                        (item) => String(item.id) === String(order.order_id),
                    );

                    return `${
                        selectedOrder?.order_no || order.order_id
                    }: ${order.message}`;
                })
                .join("\n");

            returnScanError.value = errorMessage;
        }

        // Close only when all orders are processed
        shouldClose =
            successCount > 0 &&
            returnOrdersList.value.length === 0 &&
            failedOrders.length === 0;
    } catch (error) {
        const data = error.response?.data;

        if (data?.failed_orders?.length) {
            errorMessage = data.failed_orders
                .map((order) => {
                    const selectedOrder = returnOrdersList.value.find(
                        (item) => String(item.id) === String(order.order_id),
                    );

                    return `${
                        selectedOrder?.order_no || order.order_id
                    }: ${order.message}`;
                })
                .join("\n");
        } else if (data?.errors) {
            errorMessage = Object.values(data.errors).flat().join("\n");
        } else {
            errorMessage =
                data?.message || "Unable to return orders. Please try again.";
        }

        returnScanError.value = errorMessage;

        console.error("Bulk return error:", error);
    } finally {
        returning.value = false;

        if (shouldClose) {
            closeReturnDialog();
        }

        if (successMessage) {
            notify.success(successMessage);
        }

        if (errorMessage) {
            notify.error(errorMessage);
        }
    }
};

const showReverseDialog = ref(false);
const reverseScanMode = ref("one");
const reverseScanInput = ref("");
const reverseBulkInput = ref("");
const reverseOrdersList = ref([]);
const reverseScanError = ref("");
const commonReverseNotes = ref("");
const reverseScanning = ref(false);
const reversing = ref(false);

// Count orders without reversal reasons
const missingReverseNotes = computed(() => {
    return reverseOrdersList.value.filter(
        (order) => !order.status_notes?.trim(),
    ).length;
});

// Open dialog
const openReverseDialog = () => {
    showReverseDialog.value = true;
};

// Close and reset dialog
const closeReverseDialog = () => {
    if (reversing.value || reverseScanning.value) return;

    showReverseDialog.value = false;
    reverseScanMode.value = "one";
    reverseScanInput.value = "";
    reverseBulkInput.value = "";
    reverseOrdersList.value = [];
    reverseScanError.value = "";
    commonReverseNotes.value = "";
};

// Check whether an order is delivered
const isDelivered = (order) => {
    return (
        String(order?.latest_status?.name || "")
            .trim()
            .toLowerCase() === "delivered"
    );
};

// Fetch delivered order by tracking number
const fetchReverseOrder = async (trackingNumber) => {
    // const { data } = await axios.get("/api/v1/orders/reverse/search", {
    const { data } = await axios.get("/api/v1/orders/reverse/search", {
        params: {
            tracking_number: trackingNumber,
        },
    });

    return data.order;
};

// Validate and add order
const addReverseOrder = async (trackingNumber) => {
    const order = await fetchReverseOrder(trackingNumber);

    if (!order) {
        throw new Error(`${trackingNumber}: Order not found.`);
    }

    // Only delivered orders are eligible
    if (!isDelivered(order)) {
        throw new Error(
            `${trackingNumber}: Cannot reverse order with status ${order.latest_status?.name || "Unknown"}.`,
        );
    }

    // Prevent duplicate orders
    const exists = reverseOrdersList.value.some(
        (item) => String(item.id) === String(order.id),
    );

    if (exists) {
        throw new Error(`${trackingNumber}: Order already added.`);
        // notify.error(`${trackingNumber}: Order already added.`);
    }

    reverseOrdersList.value.push({
        ...order,
        status_notes: commonReverseNotes.value.trim(),
    });
};

// Scan one order
const scanReverseOrder = async () => {
    const trackingNumber = reverseScanInput.value.trim();

    if (!trackingNumber || reverseScanning.value || reversing.value) {
        return;
    }

    reverseScanError.value = "";
    reverseScanning.value = true;

    try {
        await addReverseOrder(trackingNumber);
        reverseScanInput.value = "";
    } catch (error) {
        reverseScanError.value =
            error.response?.data?.message ||
            error.message ||
            "Failed to retrieve order.";
    } finally {
        reverseScanning.value = false;
    }
};

// Process bulk tracking numbers
const processReverseBulkInput = async () => {
    if (reverseScanning.value || reversing.value) return;

    const trackingNumbers = [
        ...new Set(
            reverseBulkInput.value
                .split(/[\s,;]+/)
                .map((value) => value.trim())
                .filter(Boolean),
        ),
    ];

    if (!trackingNumbers.length) return;

    reverseScanError.value = "";
    reverseScanning.value = true;

    const errors = [];
    const failedTrackingNumbers = [];

    try {
        for (const trackingNumber of trackingNumbers) {
            try {
                await addReverseOrder(trackingNumber);
            } catch (error) {
                errors.push(
                    error.response?.data?.message ||
                        error.message ||
                        `${trackingNumber}: Failed to retrieve order.`,
                );

                failedTrackingNumbers.push(trackingNumber);
            }
        }

        reverseScanError.value = errors.join("\n");

        // Retain unsuccessful tracking numbers
        reverseBulkInput.value = failedTrackingNumbers.join("\n");
    } finally {
        reverseScanning.value = false;
    }
};

// Apply common reason to all orders
const applyCommonReverseNotes = () => {
    const notes = commonReverseNotes.value.trim();

    if (!notes || reversing.value) return;

    reverseOrdersList.value.forEach((order) => {
        order.status_notes = notes;
    });
};

// Remove selected order
const removeReverseOrder = (index) => {
    if (reversing.value) return;

    reverseOrdersList.value.splice(index, 1);
};

const reverseOrders = async () => {
    if (reversing.value || reverseScanning.value) return;

    reverseScanError.value = "";

    if (!reverseOrdersList.value.length) {
        notify.warn("Please select at least one order.");
        return;
    }

    if (missingReverseNotes.value > 0) {
        notify.warn("Please provide a reversal reason for every order.");
        return;
    }

    const invalidOrders = reverseOrdersList.value.filter(
        (order) => !isDelivered(order),
    );

    if (invalidOrders.length) {
        notify.error("Only delivered orders can be reversed.");
        return;
    }

    const confirmed = window.confirm(
        `Are you sure you want to reverse ${reverseOrdersList.value.length} order(s) from Delivered to In transit?`,
    );

    if (!confirmed) return;

    reversing.value = true;

    let shouldClose = false;

    try {
        const payload = {
            orders: reverseOrdersList.value.map((order) => ({
                order_id: order.id,
                status_notes: order.status_notes.trim(),
            })),
        };

        const { data } = await axios.post(
            "/api/v1/orders/bulk-reverse-delivery",
            payload,
        );

        if (data.success) {
            notify.success(
                data.message || `${data.count} order(s) reversed successfully.`,
            );

            if (Number(data.count) === payload.orders.length) {
                reverseOrdersList.value = [];
                shouldClose = true;
            } else {
                reverseScanError.value =
                    "Not all orders were reversed. Verify their current statuses before retrying.";

                notify.warn(reverseScanError.value);
            }
        } else {
            reverseScanError.value =
                data.message || "Failed to reverse orders.";

            notify.error(reverseScanError.value);
        }
    } catch (error) {
        reverseScanError.value =
            error.response?.data?.message ||
            "An error occurred while reversing orders.";

        notify.error(reverseScanError.value);
    } finally {
        reversing.value = false;

        if (shouldClose) {
            closeReverseDialog();
        }
    }
};

const showUndispatchDialog = ref(false);
const undispatching = ref(false);
const undispatchScanning = ref(false);

const undispatchScanMode = ref("one");
const undispatchScanInput = ref("");
const undispatchBulkInput = ref("");
const undispatchScanError = ref("");

const undispatchOrdersList = ref([]);

const commonUndispatchReason = ref("");
const commonUndispatchNotes = ref("");
const commonRecallDate = ref("");
const commonDeliveryDate = ref("");

const today = computed(() => {
    const date = new Date();

    return [
        date.getFullYear(),
        String(date.getMonth() + 1).padStart(2, "0"),
        String(date.getDate()).padStart(2, "0"),
    ].join("-");
});

const eligibleUndispatchStatuses = [
    "Awaiting Dispatch",
    "Dispatched",
    "In transit",
];

const undispatchReasons = [
    "Customer travelled",
    "Customer unreachable",
    "Customer cancelled",
    "Customer will call back",
    "Customer unavailable",
    "Incorrect delivery location",
    "Delivery postponed",
    "Incorrect dispatch",
    "Operational challenges",
    "Other",
];

const getUndispatchOrderStatus = (order) => {
    return (
        order.latest_status?.status?.name ||
        order.latest_status?.name ||
        "Unknown"
    );
};

const isEligibleForUndispatch = (order) => {
    return eligibleUndispatchStatuses.some(
        (status) =>
            status.toLowerCase() ===
            getUndispatchOrderStatus(order).trim().toLowerCase(),
    );
};

const getLatestDeliveryAgent = (order) => {
    const assignments = (order.assignments || [])
        .filter(
            (assignment) =>
                assignment.role === "Delivery Agent" &&
                ["assigned", "active"].includes(
                    assignment.status?.toLowerCase(),
                ) &&
                !assignment.deleted_at,
        )
        .sort((a, b) => {
            return (
                new Date(b.created_at) - new Date(a.created_at) || b.id - a.id
            );
        });

    return assignments[0]?.user || order.rider || null;
};

const missingUndispatchDetails = computed(() => {
    return undispatchOrdersList.value.filter(
        (order) => !order.undispatch_reason || !order.status_notes?.trim(),
    ).length;
});

const openUndispatchDialog = () => {
    showUndispatchDialog.value = true;
};

const closeUndispatchDialog = () => {
    if (undispatching.value || undispatchScanning.value) return;

    showUndispatchDialog.value = false;

    undispatchOrdersList.value = [];
    undispatchScanInput.value = "";
    undispatchBulkInput.value = "";
    undispatchScanError.value = "";
    undispatchScanMode.value = "one";

    commonUndispatchReason.value = "";
    commonUndispatchNotes.value = "";
    commonRecallDate.value = "";
    commonDeliveryDate.value = "";
};

const addUndispatchOrder = (order) => {
    if (!order?.id) {
        throw new Error("Order not found.");
    }

    if (!isEligibleForUndispatch(order)) {
        throw new Error(
            `Order ${order.order_no} cannot be undispatched. ` +
                `Current status: ${getUndispatchOrderStatus(order)}.`,
        );
    }

    const alreadyAdded = undispatchOrdersList.value.some(
        (item) => String(item.id) === String(order.id),
    );

    if (alreadyAdded) {
        throw new Error(`Order ${order.order_no} has already been added.`);
    }

    undispatchOrdersList.value.push({
        ...order,

        undispatch_reason: commonUndispatchReason.value || "",
        status_notes: commonUndispatchNotes.value || "",

        // Separate editable fields to preserve existing order dates
        new_recall_date: commonRecallDate.value || "",
        new_delivery_date: commonDeliveryDate.value || "",
    });
};

const fetchUndispatchOrder = async (tracking) => {
    const trackingNumber = tracking.trim();

    if (!trackingNumber) {
        throw new Error("Please enter a tracking number.");
    }

    const { data } = await axios.get(
        `/api/v1/orders/undispatch/${encodeURIComponent(trackingNumber)}`,
    );

    if (!data.success || !data.data) {
        throw new Error(data.message || `Order ${trackingNumber} not found.`);
    }

    return data.data;
};
const scanUndispatchOrder = async () => {
    if (undispatchScanning.value || undispatching.value) return;

    const tracking = undispatchScanInput.value.trim();

    if (!tracking) return;

    undispatchScanError.value = "";
    undispatchScanning.value = true;

    try {
        const order = await fetchUndispatchOrder(tracking);

        addUndispatchOrder(order);

        undispatchScanInput.value = "";
    } catch (error) {
        undispatchScanError.value =
            error.response?.data?.message ||
            error.message ||
            "Failed to find order.";

        notify.error(undispatchScanError.value);
    } finally {
        undispatchScanning.value = false;
    }
};

const processUndispatchBulkInput = async () => {
    if (undispatchScanning.value || undispatching.value) return;

    const trackingNumbers = [
        ...new Set(
            undispatchBulkInput.value
                .split(/[,\n\r]+/)
                .map((value) => value.trim())
                .filter(Boolean),
        ),
    ];

    if (!trackingNumbers.length) {
        notify.warn("Please enter tracking numbers.");
        return;
    }

    undispatchScanning.value = true;
    undispatchScanError.value = "";

    const errors = [];
    const failedTrackingNumbers = [];
    let addedCount = 0;

    try {
        for (const tracking of trackingNumbers) {
            try {
                const order = await fetchUndispatchOrder(tracking);

                addUndispatchOrder(order);

                addedCount++;
            } catch (error) {
                failedTrackingNumbers.push(tracking);

                errors.push(
                    `${tracking}: ${
                        error.response?.data?.message ||
                        error.message ||
                        "Failed to add order."
                    }`,
                );
            }
        }

        undispatchBulkInput.value = failedTrackingNumbers.join("\n");

        if (addedCount > 0) {
            notify.success(`${addedCount} order(s) added.`);
        }

        if (errors.length > 0) {
            undispatchScanError.value = errors.join("\n");

            notify.warn(`${errors.length} order(s) could not be added.`);
        }
    } finally {
        undispatchScanning.value = false;
    }
};

const applyCommonUndispatchDetails = () => {
    if (undispatching.value || undispatchScanning.value) return;

    undispatchOrdersList.value.forEach((order) => {
        if (commonUndispatchReason.value) {
            order.undispatch_reason = commonUndispatchReason.value;
        }

        if (commonUndispatchNotes.value.trim()) {
            order.status_notes = commonUndispatchNotes.value.trim();
        }

        if (commonRecallDate.value) {
            order.new_recall_date = commonRecallDate.value;
        }

        if (commonDeliveryDate.value) {
            order.new_delivery_date = commonDeliveryDate.value;
        }
    });
};

const removeUndispatchOrder = (index) => {
    if (undispatching.value || undispatchScanning.value) return;

    undispatchOrdersList.value.splice(index, 1);
};

const undispatchOrders = async () => {
    if (undispatching.value || undispatchScanning.value) return;

    undispatchScanError.value = "";

    if (!undispatchOrdersList.value.length) {
        notify.warn("Please select at least one order.");
        return;
    }

    if (missingUndispatchDetails.value > 0) {
        undispatchScanError.value =
            "Every order must have an undispatch reason and status notes.";

        notify.warn(undispatchScanError.value);
        return;
    }

    const invalidOrders = undispatchOrdersList.value.filter(
        (order) => !isEligibleForUndispatch(order),
    );

    if (invalidOrders.length > 0) {
        undispatchScanError.value =
            "Some selected orders are not eligible for undispatch.";

        notify.error(undispatchScanError.value);
        return;
    }

    const invalidDates = undispatchOrdersList.value.filter(
        (order) =>
            (order.new_recall_date && order.new_recall_date < today.value) ||
            (order.new_delivery_date && order.new_delivery_date < today.value),
    );

    if (invalidDates.length > 0) {
        undispatchScanError.value =
            "Recall and delivery dates cannot be in the past.";

        notify.warn(undispatchScanError.value);
        return;
    }

    const confirmed = window.confirm(
        `Are you sure you want to undispatch ${undispatchOrdersList.value.length} order(s)?`,
    );

    if (!confirmed) return;

    undispatching.value = true;

    let shouldClose = false;
    let successMessage = "";

    try {
        const payload = {
            orders: undispatchOrdersList.value.map((order) => ({
                order_id: order.id,

                reason: order.undispatch_reason,

                status_notes: order.status_notes.trim(),

                recall_date: order.new_recall_date || null,

                delivery_date: order.new_delivery_date || null,
            })),
        };

        const { data } = await axios.post(
            "/api/v1/orders/bulk-undispatch",
            payload,
        );

        const undispatchedIds = new Set((data.undispatched || []).map(String));

        const failedOrders = data.failed || [];

        // Remove successful orders only
        undispatchOrdersList.value = undispatchOrdersList.value.filter(
            (order) => !undispatchedIds.has(String(order.id)),
        );

        if (undispatchedIds.size > 0) {
            successMessage =
                data.message ||
                `${undispatchedIds.size} order(s) undispatched successfully.`;
        }

        if (failedOrders.length > 0) {
            undispatchScanError.value = failedOrders
                .map((order) => {
                    if (typeof order !== "object" || order === null) {
                        return `Order ${order}: Failed to undispatch.`;
                    }

                    return `Order ${order.order_id || order.id || "Unknown"}: ${
                        order.message || order.reason || "Failed to undispatch."
                    }`;
                })
                .join("\n");

            notify.error(
                `${failedOrders.length} order(s) failed to undispatch.`,
            );
        } else if (undispatchOrdersList.value.length > 0) {
            undispatchScanError.value =
                "Some orders were not confirmed as undispatched. Verify their current statuses.";

            notify.warn(undispatchScanError.value);
        }

        shouldClose =
            data.success === true &&
            undispatchOrdersList.value.length === 0 &&
            failedOrders.length === 0;
    } catch (error) {
        console.error("Undispatch error:", error);

        undispatchScanError.value =
            error.response?.data?.message ||
            "Failed to undispatch orders. Please try again.";

        notify.error(undispatchScanError.value);
    } finally {
        undispatching.value = false;

        if (shouldClose) {
            closeUndispatchDialog();

            // await nextTick();
        }

        if (successMessage) {
            notify.success(successMessage);
        }
    }
};

// ─── Fetch options on mount ─────────────────────────────────────────────────
onMounted(async () => {
    try {
        const [citiesRes, zonesRes, ridersRes] = await Promise.all([
            axios.get("/api/v1/cities").catch(() => ({ data: { data: [] } })),
            axios.get("/api/v1/zones").catch(() => ({ data: { data: [] } })),
            axios.get("/api/v1/riders").catch(() => ({ data: { data: [] } })),
        ]);
        const normalize = (res) => {
            const d = res?.data;
            if (Array.isArray(d)) return d;
            if (Array.isArray(d?.data)) return d.data;
            return [];
        };
        cityOptions.value = normalize(citiesRes);
        zoneFromOptions.value = normalize(zonesRes);
        zoneToOptions.value = normalize(zonesRes);
        riderOptions.value = normalize(ridersRes);
    } catch (e) {
        console.error("Failed to load options", e);
    }

    // notify.success("Notification test");
});

// ─── Dialog controls ─────────────────────────────────────────────────────────
const openScanDispatchDialog = () => {
    scannedOrders.value = [];
    scanInput.value = "";
    bulkInput.value = "";
    scanError.value = "";
    form.value = {
        // cityFrom: "",
        // zoneFrom: "",
        cityTo: "",
        zoneTo: "",
        deliveryMan: "",
        courrier: "",
    };
    dialogOpen.value = true;
};

// const openReverseDeliveredDialog = () => {
//     dialogOpen.value = true;
// };

const closeDialog = () => {
    dialogOpen.value = false;
};

// ─── Scanning ────────────────────────────────────────────────────────────────
const scanOrder = async () => {
    const tracking = scanInput.value.trim();
    if (!tracking) return;
    scanError.value = "";

    // Check duplicate
    if (scannedOrders.value.find((o) => o.trackingNumber === tracking)) {
        scanError.value = `Order with tracking number "${tracking}" is already added.`;
        return;
    }

    try {
        const res = await axios.get(`/api/v1/orders/by-tracking/${tracking}`);
        const order = res.data?.data;
        if (!order) {
            notify.error();
            scanError.value = `No order found for tracking number: ${tracking}`;
            return;
        }
        scannedOrders.value.push({
            id: order.id,
            seller: order.vendor?.name || "Unknown",
            customerName:
                order.shipping_address?.full_name ||
                order.customer?.full_name ||
                "-",
            shippingDate: order.delivery_date || "-",
            trackingNumber: tracking,
            totalPrice: order.total_price || "0.00",
            shippingStatus:
                order.latest_status?.status?.name || "Awaiting Dispatch",
        });
        scanInput.value = "";
    } catch (err) {
        scanError.value =
            err.response?.data?.message || `Order not found for: ${tracking}`;
    }
};

const processBulkInput = async () => {
    const lines = bulkInput.value
        .split(/[\n,]+/)
        .map((s) => s.trim())
        .filter(Boolean);

    scanError.value = "";
    for (const tracking of lines) {
        if (!scannedOrders.value.find((o) => o.trackingNumber === tracking)) {
            scanInput.value = tracking;
            await scanOrder();
        }
    }
    bulkInput.value = "";
    scanInput.value = "";
};

const removeOrder = (index) => {
    scannedOrders.value.splice(index, 1);
};

// ─── Dispatch ─────────────────────────────────────────────────────────────────
// const dispatchOrders = async () => {
//     if (scannedOrders.value.length === 0) return;
//     if (!form.value.cityTo || !form.value.deliveryMan) {
//         scanError.value =
//             "Please fill in all required fields (City To, Delivery Man).";
//         return;
//     }

//     dispatching.value = true;
//     scanError.value = "";
//     try {
//         await axios.post("/api/v1/orders/dispatch", {
//             order_ids: scannedOrders.value.map((o) => o.id),
//             // city_from: form.value.cityFrom,
//             // zone_from: form.value.zoneFrom,
//             city_to: form.value.cityTo,
//             zone_to: form.value.zoneTo,
//             rider_id: form.value.deliveryMan,
//             courrier_id: form.value.courrier || null,
//         });
//         closeDialog();
//     } catch (err) {
//         scanError.value =
//             err.response?.data?.message ||
//             "Failed to dispatch orders. Please try again.";
//     } finally {
//         dispatching.value = false;
//     }
// };

const dispatchOrders = async () => {
    // Prevent duplicate submissions
    if (dispatching.value) return;

    scanError.value = "";

    // Validate selected orders
    if (scannedOrders.value.length === 0) {
        notify.warn("Please select at least one order.");
        return;
    }

    // Validate required fields
    if (!form.value.cityTo || !form.value.deliveryMan) {
        scanError.value =
            "Please fill in all required fields (City To, Delivery Man).";

        notify.warn(scanError.value);
        return;
    }

    // Confirm dispatch
    const confirmed = window.confirm(
        `Are you sure you want to dispatch ${scannedOrders.value.length} order(s)?`,
    );

    if (!confirmed) return;

    dispatching.value = true;

    try {
        const payload = {
            order_ids: scannedOrders.value.map((order) => order.id),
            city_to: form.value.cityTo,
            zone_to: form.value.zoneTo,
            rider_id: form.value.deliveryMan,
            courrier_id: form.value.courrier || null,
        };

        const { data } = await axios.post("/api/v1/orders/dispatch", payload);

        // Successfully dispatched order IDs
        const dispatchedIds = new Set((data.dispatched || []).map(String));

        // Failed orders
        const failedOrders = data.failed || [];

        // Remove successfully dispatched orders
        scannedOrders.value = scannedOrders.value.filter(
            (order) => !dispatchedIds.has(String(order.id)),
        );

        // Success notification
        if (dispatchedIds.size > 0) {
            notify.success(
                data.message ||
                    `${dispatchedIds.size} order(s) dispatched successfully.`,
            );
        }

        // Handle failed orders
        if (failedOrders.length > 0) {
            scanError.value = failedOrders
                .map((order) => {
                    if (typeof order !== "object" || order === null) {
                        return `Order ${order}: Failed to dispatch.`;
                    }

                    return `Order ${order.order_id || order.id || "Unknown"}: ${
                        order.message || order.reason || "Failed to dispatch."
                    }`;
                })
                .join("\n");

            notify.error(`${failedOrders.length} order(s) failed to dispatch.`);
        } else if (scannedOrders.value.length > 0) {
            scanError.value =
                data.message ||
                "Some orders could not be dispatched. Verify their statuses.";

            notify.warn(scanError.value);
        }

        // Close dialog only when all orders are dispatched
        if (
            scannedOrders.value.length === 0 &&
            failedOrders.length === 0 &&
            data.success
        ) {
            closeDialog();
        }
    } catch (error) {
        scanError.value =
            error.response?.data?.message ||
            "Failed to dispatch orders. Please try again.";

        notify.error(scanError.value);
    } finally {
        dispatching.value = false;
    }
};
</script>

<style scoped>
.modal-enter-active,
.modal-leave-active {
    transition: opacity 0.2s ease;
}
.modal-enter-from,
.modal-leave-to {
    opacity: 0;
}
.modal-enter-active .relative,
.modal-leave-active .relative {
    transition: transform 0.2s ease;
}
.modal-enter-from .relative,
.modal-leave-to .relative {
    transform: scale(0.96) translateY(8px);
}
</style>
