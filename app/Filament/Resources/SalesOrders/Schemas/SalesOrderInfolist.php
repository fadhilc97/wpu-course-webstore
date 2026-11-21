<?php

namespace App\Filament\Resources\SalesOrders\Schemas;

use App\Models\SalesOrder;
use App\Services\RegionQueryService;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\RepeatableEntry\TableColumn;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Number;

class SalesOrderInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Sales Order General Information')
                    ->inlineLabel()
                    ->columnSpan('full')
                    ->description('Meta & Customer Info')
                    ->schema([
                        TextEntry::make('trx_id')->label('TRX ID'),
                        TextEntry::make('status')
                            ->formatStateUsing(fn ($state) => $state->label()),
                        TextEntry::make('due_date_at')->label('Due Date'),
                        TextEntry::make('customer_full_name')->label('Customer Full Name'),
                        TextEntry::make('customer_email')->label('Customer Email'),
                        TextEntry::make('customer_phone')->label('Customer Phone'),
                        TextEntry::make('address_line')->label('Shipping Address')
                            ->formatStateUsing(function ($state, SalesOrder $sales_order) {
                                $region = app(RegionQueryService::class)->searchRegionByCode($sales_order->destination_code);

                                return "$state, {$region->label}";
                            }),
                    ]),
                Section::make('Shipping Details')
                    ->inlineLabel()
                    ->columnSpan('full')
                    ->collapsed()
                    ->schema([
                        TextEntry::make('shipping_driver')
                            ->label('Vendor'),
                        TextEntry::make('shipping_courier'),
                        TextEntry::make('shipping_service'),
                        TextEntry::make('shipping_estimated_delivery'),
                        TextEntry::make('shipping_weight')
                            ->suffix(' gram'),
                        TextEntry::make('shipping_receipt_number'),
                    ]),
                RepeatableEntry::make('items')
                    ->hiddenLabel()
                    ->columnSpan('full')
                    ->columns(4)
                    ->table([
                        TableColumn::make('Name'),
                        TableColumn::make('Quantity'),
                        TableColumn::make('Price'),
                        TableColumn::make('Total'),
                    ])
                    ->schema([
                        TextEntry::make('name')
                            ->formatStateUsing(fn ($state, Model $record) => "($record->sku) $state"),
                        TextEntry::make('quantity'),
                        TextEntry::make('price')
                            ->formatStateUsing(fn ($state) => Number::currency($state)),
                        TextEntry::make('total')
                            ->formatStateUsing(fn ($state) => Number::currency($state)),
                    ]),
                Section::make('Shipping Details')
                    ->inlineLabel()
                    ->columnSpan('full')
                    ->schema([
                        TextEntry::make('payment_label'),
                        TextEntry::make('payment_paid_at')
                            ->label('Paid At'),
                        TextEntry::make('sub_total')
                            ->formatStateUsing(fn ($state) => Number::currency($state)),
                        TextEntry::make('shipping_total')
                            ->formatStateUsing(fn ($state) => Number::currency($state)),
                        TextEntry::make('total')
                            ->formatStateUsing(fn ($state) => Number::currency($state)),
                    ]),
            ]);
    }
}
