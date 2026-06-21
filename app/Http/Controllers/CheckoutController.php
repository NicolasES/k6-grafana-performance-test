<?php

namespace App\Http\Controllers;

use App\Application\DTOs\Input\CheckoutInputDTO;
use App\Application\DTOs\Input\CheckoutItemDTO;
use App\Application\UseCases\ProcessCheckoutUseCase;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Exception;

use App\Application\UseCases\ProcessEventDrivenCheckoutUseCase;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly ProcessCheckoutUseCase $checkoutUseCase,
        private readonly ProcessEventDrivenCheckoutUseCase $eventDrivenCheckoutUseCase
    ) {}

    public function store(Request $request): JsonResponse
    {
        // 1 & 2. Validation and DTO Builder
        $inputDto = $this->buildInputDto($request);

        // 3. Execute
        try {
            $outputDto = $this->checkoutUseCase->execute($inputDto);

            return response()->json([
                'status' => 'success',
                'order_id' => $outputDto->orderId,
                'order_status' => $outputDto->status,
                'total_amount' => $outputDto->totalAmount,
            ], 201);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 400);
        }
    }

    public function storeEventDriven(Request $request): JsonResponse
    {
        $inputDto = $this->buildInputDto($request);

        try {
            $outputDto = $this->eventDrivenCheckoutUseCase->execute($inputDto);

            return response()->json([
                'status' => 'success',
                'order_id' => $outputDto->orderId,
                'order_status' => $outputDto->status,
                'total_amount' => $outputDto->totalAmount,
            ], 202); // 202 Accepted because processing is async
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 400);
        }
    }

    private function buildInputDto(Request $request): CheckoutInputDTO
    {
        $validated = $request->validate([
            'email' => 'required|email|max:255',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|integer|min:1',
            'items.*.quantity' => 'required|integer|min:1|max:1000',
        ]);

        $itemsDto = array_map(function ($item) {
            return new CheckoutItemDTO($item['product_id'], $item['quantity']);
        }, $validated['items']);

        return new CheckoutInputDTO($itemsDto, $validated['email']);
    }
}
