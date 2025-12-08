<?php

namespace App\Http\Controllers;

use App\Models\ResourceTransfer;
use App\Models\Territory;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ResourceTransferController extends Controller
{
    /**
     * 輸送管理画面
     */
    public function index(): Response
    {
        $character = auth()->user()->characters()->first();
        $territory = $this->getCurrentTerritory($character);

        // 現在の領地からの送信中輸送
        $outgoingTransfers = $territory->outgoingTransfers()
            ->where('status', 'pending')
            ->with(['toTerritory'])
            ->get();

        // 現在の領地への到着予定輸送
        $incomingTransfers = $territory->incomingTransfers()
            ->where('status', 'pending')
            ->with(['fromTerritory'])
            ->get();

        // キャラクターの全領地（輸送先候補）
        $territories = $character->territories()
            ->where('id', '!=', $territory->id)
            ->with(['resource'])
            ->get();

        return Inertia::render('Game/ResourceTransfer/Index', [
            'territory' => $territory,
            'outgoingTransfers' => $outgoingTransfers,
            'incomingTransfers' => $incomingTransfers,
            'territories' => $territories,
        ]);
    }

    /**
     * 現在選択中の領地を取得
     */
    private function getCurrentTerritory($character)
    {
        $territoryId = session('current_territory_id');

        if ($territoryId) {
            $territory = $character->territories()
                ->with(['resource', 'outgoingTransfers', 'incomingTransfers'])
                ->find($territoryId);

            if ($territory) {
                return $territory;
            }
        }

        $territory = $character->territories()
            ->with(['resource', 'outgoingTransfers', 'incomingTransfers'])
            ->where('is_capital', true)
            ->first();

        if ($territory) {
            session(['current_territory_id' => $territory->id]);
            return $territory;
        }

        $territory = $character->territories()
            ->with(['resource', 'outgoingTransfers', 'incomingTransfers'])
            ->first();

        if ($territory) {
            session(['current_territory_id' => $territory->id]);
        }

        return $territory;
    }

    /**
     * 輸送開始
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'from_territory_id' => 'required|exists:territories,id',
            'to_territory_id' => 'required|exists:territories,id|different:from_territory_id',
            'food' => 'required|integer|min:0',
            'wood' => 'required|integer|min:0',
            'gold' => 'required|integer|min:0',
            'stone' => 'required|integer|min:0',
        ]);

        // 少なくとも1つの資源が輸送されているか確認
        $totalResources = $validated['food'] + $validated['wood'] + $validated['gold'] + $validated['stone'];
        if ($totalResources <= 0) {
            return back()->withErrors(['error' => '輸送する資源を選択してください']);
        }

        $character = auth()->user()->characters()->first();
        $fromTerritory = Territory::with('resource')->findOrFail($validated['from_territory_id']);
        $toTerritory = Territory::findOrFail($validated['to_territory_id']);

        // 両方の領地が自分のものか確認
        if ($fromTerritory->character_id !== $character->id || $toTerritory->character_id !== $character->id) {
            return back()->withErrors(['error' => '自分の領地ではありません']);
        }

        // 資源が足りるか確認
        $resource = $fromTerritory->resource;
        if ($resource->food < $validated['food'] ||
            $resource->wood < $validated['wood'] ||
            $resource->gold < $validated['gold'] ||
            $resource->stone < $validated['stone']) {
            return back()->withErrors(['error' => '資源が不足しています']);
        }

        // 資源を消費
        $resource->food -= $validated['food'];
        $resource->wood -= $validated['wood'];
        $resource->gold -= $validated['gold'];
        $resource->stone -= $validated['stone'];
        $resource->save();

        // 必要ターン数を計算
        $turnsRequired = ResourceTransfer::calculateTurnsRequired($fromTerritory, $toTerritory);

        // 輸送レコードを作成
        ResourceTransfer::create([
            'from_territory_id' => $fromTerritory->id,
            'to_territory_id' => $toTerritory->id,
            'food' => $validated['food'],
            'wood' => $validated['wood'],
            'gold' => $validated['gold'],
            'stone' => $validated['stone'],
            'status' => 'pending',
            'turns_remaining' => $turnsRequired,
        ]);

        return redirect()->route('game.transfer')->with('success', '輸送を開始しました');
    }

    /**
     * 輸送キャンセル
     */
    public function cancel(ResourceTransfer $transfer)
    {
        $character = auth()->user()->characters()->first();

        // 送信元が自分の領地か確認
        if ($transfer->fromTerritory->character_id !== $character->id) {
            abort(403);
        }

        $transfer->cancel();

        return redirect()->route('game.transfer')->with('success', '輸送をキャンセルしました');
    }
}
