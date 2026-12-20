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
                            class="flex items-center gap-2 px-4 py-2 bg-teal-500 hover:bg-teal-600 text-white text-sm font-medium rounded-lg transition-colors"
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
                                    d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"
                                />
                            </svg>
                            Undispatch Orders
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

                        <!-- add Delivered to In Transit -->

                        <button
                            @click="openReverseDialog"
                            class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-lg flex items-center gap-2"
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
                                    d="M9 14L4 9m0 0l5-5M4 9h11a5 5 0 010 10h-2"
                                />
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
                                    <li>Current quantity will be increased.</li>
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

// Submit reversal
const reverseOrders = async () => {
    if (reversing.value || reverseScanning.value) return;

    reverseScanError.value = "";

    if (!reverseOrdersList.value.length) {
        reverseScanError.value = "Please select at least one order.";
        return;
    }

    if (missingReverseNotes.value > 0) {
        reverseScanError.value =
            "Please provide a reversal reason for every order.";
        return;
    }

    const invalidOrders = reverseOrdersList.value.filter(
        (order) => !isDelivered(order),
    );

    if (invalidOrders.length) {
        reverseScanError.value = "Only delivered orders can be reversed.";
        return;
    }

    const confirmed = window.confirm(
        `Are you sure you want to reverse ${reverseOrdersList.value.length} order(s) from Delivered to In transit?`,
    );

    if (!confirmed) return;

    reversing.value = true;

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

        // Remove successfully reversed orders only
        const successfulIds = new Set(
            (data.successful_orders || []).map(String),
        );

        reverseOrdersList.value = reverseOrdersList.value.filter(
            (order) => !successfulIds.has(String(order.id)),
        );

        // Display failed orders and reasons
        reverseScanError.value = (data.failed_orders || [])
            .map((order) => `${order.order_id}: ${order.message}`)
            .join("\n");

        if (successfulIds.size > 0) {
            // Replace with your existing notification mechanism
            // alert(`${successfulIds.size} order(s) reversed successfully.`);

            notifty.success(
                `${successfulIds.size} order(s) reversed successfully.`,
            )
``
        }

        // Refresh your main orders table here
        // refreshOrders();
    } catch (error) {
        reverseScanError.value =
            error.response?.data?.message ||
            "An error occurred while reversing orders.";
    } finally {
        reversing.value = false;

        if (reverseOrdersList.value.length === 0) {
            closeReverseDialog();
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
const dispatchOrders = async () => {
    if (scannedOrders.value.length === 0) return;
    if (!form.value.cityTo || !form.value.deliveryMan) {
        scanError.value =
            "Please fill in all required fields (City To, Delivery Man).";
        return;
    }

    dispatching.value = true;
    scanError.value = "";
    try {
        await axios.post("/api/v1/orders/dispatch", {
            order_ids: scannedOrders.value.map((o) => o.id),
            // city_from: form.value.cityFrom,
            // zone_from: form.value.zoneFrom,
            city_to: form.value.cityTo,
            zone_to: form.value.zoneTo,
            rider_id: form.value.deliveryMan,
            courrier_id: form.value.courrier || null,
        });
        closeDialog();
    } catch (err) {
        scanError.value =
            err.response?.data?.message ||
            "Failed to dispatch orders. Please try again.";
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
