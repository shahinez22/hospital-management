@extends('layouts.app')

@section('title', 'Notifications')

@section('header', 'Notifications')

@section('content')
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-2">
                <h3 class="text-lg font-semibold text-gray-900">
                    @php
                        $unreadCount = Auth::user()->unreadNotifications->count();
                    @endphp
                    @if($unreadCount > 0)
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">{{ $unreadCount }} unread</span>
                    @endif
                </h3>
            </div>
            @if($unreadCount > 0)
                <form method="POST" action="{{ route('notifications.mark-all-read') }}">
                    @csrf
                    <button type="submit" class="text-sm font-medium text-blue-600 hover:text-blue-500">Mark all as read</button>
                </form>
            @endif
        </div>

        <div class="overflow-hidden bg-white rounded-lg shadow">
            <div class="divide-y divide-gray-200">
                @forelse($notifications ?? [] as $notification)
                    <div class="p-4 hover:bg-gray-50 {{ $notification->read_at ? '' : 'bg-blue-50' }}">
                        <div class="flex items-start justify-between">
                            <div class="flex items-start space-x-3">
                                <div class="flex-shrink-0 mt-0.5">
                                    @php
                                        $iconColor = 'text-blue-500';
                                        $bgColor = 'bg-blue-100';
                                        if(isset($notification->data['type'])) {
                                            switch($notification->data['type']) {
                                                case 'appointment': $iconColor = 'text-blue-500'; $bgColor = 'bg-blue-100'; break;
                                                case 'billing': $iconColor = 'text-yellow-500'; $bgColor = 'bg-yellow-100'; break;
                                                case 'prescription': $iconColor = 'text-purple-500'; $bgColor = 'bg-purple-100'; break;
                                                case 'system': $iconColor = 'text-gray-500'; $bgColor = 'bg-gray-100'; break;
                                                default: $iconColor = 'text-blue-500'; $bgColor = 'bg-blue-100';
                                            }
                                        }
                                    @endphp
                                    <div class="p-2 rounded-lg {{ $bgColor }}">
                                        <svg class="w-5 h-5 {{ $iconColor }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                        </svg>
                                    </div>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">{{ $notification->data['title'] ?? 'Notification' }}</p>
                                    <p class="mt-0.5 text-sm text-gray-500">{{ $notification->data['message'] ?? '' }}</p>
                                    <p class="mt-1 text-xs text-gray-400">{{ $notification->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                            <div class="flex items-center space-x-2 ml-4">
                                @if(!$notification->read_at)
                                    <form method="POST" action="{{ route('notifications.mark-read', $notification->id) }}">
                                        @csrf
                                        <button type="submit" class="text-xs font-medium text-blue-600 hover:text-blue-500">Mark read</button>
                                    </form>
                                @endif
                                @if(isset($notification->data['url']))
                                    <a href="{{ $notification->data['url'] }}" class="text-xs font-medium text-gray-500 hover:text-gray-700">View</a>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-12 text-sm text-center text-gray-500">
                        <svg class="w-16 h-16 mx-auto mb-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        <p>No notifications yet.</p>
                        <p class="mt-1 text-xs text-gray-400">You will see notifications here when they arrive.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
