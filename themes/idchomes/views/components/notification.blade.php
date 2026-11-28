@php
 $toastMessages = ['Coupon code not found','Coupon code has expired','Coupon code is not active yet','Coupon code has reached its maximum uses','You have already used this coupon the maximum number of times allowed','Coupon code is not valid for any items in your cart','Too many attempts. Please try again later.','Coupon code already applied','Coupon code applied successfully','No coupon code applied','Coupon code removed successfully','Your cart is empty','You must accept the terms of service','This coupon can no longer be used','An error occurred while processing your order. Please try again later.','You are adding items too quickly. Please wait a moment and try again.','Message sent successfully','Message sent successfully.','Ticket closed successfully','Ticket closed successfully.'];
 $toastTranslations = array_combine($toastMessages, array_map(fn($text) => __($text), $toastMessages));
@endphp
<div x-data="{ translations: {{ \Illuminate\Support\Js::from($toastTranslations) }} }">
    <template x-for="(notification, index) in $store.notifications.notifications" :key="notification.id">
        <div x-show="notification.show" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-90" @click="$store.notifications.removeNotification(notification.id)"
            :class="notification.type === 'success' ? 'idc-toast-success' : 'idc-toast-error'"
            role="status" aria-live="polite" class="idc-toast fixed text-white px-4 py-2 rounded shadow-md mb-4 z-50"
            :style="'top: ' + (122 + index * 76) + 'px;left: 50%; transform: translateX(-50%);'">
            <p x-text="Object.prototype.hasOwnProperty.call(translations, notification.message) ? translations[notification.message] : notification.message"></p>
        </div>
    </template>
</div>
