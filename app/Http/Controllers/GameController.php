<?php

namespace App\Http\Controllers;

use App\Models\DartMatch;
use App\Models\Leg;
use App\Models\Visit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class GameController extends Controller
{
    public function store(Request $request)
    {
        //store the results of a players game
        $result = match ($request->input('action')) {
            'start' => $this->start($request),
            'leg_start' => $this->legStart($request),
            'visit' => $this->visit($request),
            'undo' => $this->undo($request),
            'leg_end' => $this->legEnd($request),
            'record' => $this->record($request),
            default => abort(422, 'Unknown action'),
        };

        return response()->json(['success' => true] + $result);
    }

    private function start(Request $request): array
    {
        //validation conducted to ensure correct value managment 
        $data = $request->validate([
            'awayId' => ['required', 'integer', 'exists:players,id', Rule::notIn([Auth::id()])],
            'type' => ['required', 'in:301,501'],
            'legsToWin' => ['required', 'integer', 'between:1,21'],
        ]);

        $match = DartMatch::create([
            'home_id' => Auth::id(),
            'away_id' => $data['awayId'],
            'type' => $data['type'],
            'legs_to_win' => $data['legsToWin'],
        ]);
        //create a new instance of a match object and return the id to be used within DB operations
        return ['matchId' => $match->id];
    }

    // only the player who started a match can change it, and only until it is recorded
    private function ownMatch($id): DartMatch
    {
        return DartMatch::where('home_id', Auth::id())->whereNull('winner_id')->findOrFail($id);
    }

    private function ownLeg($id): Leg
    {
        $leg = Leg::findOrFail($id);
        $this->ownMatch($leg->match_id);

        return $leg;
    }

    private function legStart(Request $request): array
    {
        $data = $request->validate([
            'matchId' => ['required', 'integer'],
            'legNumber' => ['required', 'integer', 'min:1'],
        ]);

        $leg = Leg::firstOrCreate([
            'match_id' => $this->ownMatch($data['matchId'])->id,
            'leg_number' => $data['legNumber'],
        ]);
        //create a new instance of a leg object and return the id to be used within DB operations

        return ['legId' => $leg->id];
    }

    private function visit(Request $request): array
    {
        $data = $request->validate([
            'legId' => ['required', 'integer'],
            'playerId' => ['required', 'integer'],
            'score' => ['required', 'integer', 'between:0,180'],
            'dartsThrown' => ['required', 'integer', 'between:1,3'],
            'dartsAtDouble' => ['required', 'integer', 'between:0,3'],
            'isBust' => ['required', 'boolean'],
        ]);

        $leg = $this->ownLeg($data['legId']);
        abort_unless($leg->match->hasPlayer($data['playerId']), 422);

        $visit = $leg->addVisit(
            $data['playerId'],
            $data['score'],
            $data['dartsThrown'],
            $data['dartsAtDouble'],
            $data['isBust']
        );
        //create a new instance of a visit object and return the id to be used within DB operations

        return ['visitId' => $visit->id];
    }

    //An example of CRUD implementation - delete function 
    private function undo(Request $request): array
    {
        $visit = Visit::findOrFail($request->integer('visitId'));
        $this->ownLeg($visit->leg_id);
        $visit->delete();

        return [];
    }

    private function legEnd(Request $request): array
    {
        $leg = $this->ownLeg($request->integer('legId'));
        $winnerId = $request->integer('winnerId');
        abort_unless($leg->match->hasPlayer($winnerId), 422);
        $leg->setWinner($winnerId);
        //record winnner return empty 
        return [];
    }

    private function record(Request $request): array
    {
        $match = $this->ownMatch($request->integer('matchId'));
        $home = $match->legs()->where('winner_id', $match->home_id)->count();
        $away = $match->legs()->where('winner_id', $match->away_id)->count();
        abort_unless(max($home, $away) === $match->legs_to_win, 422);

        $match->update([
            'home_legs' => $home,
            'away_legs' => $away,
            'winner_id' => $home > $away ? $match->home_id : $match->away_id,
        ]);
        //update DB with required values
        return [];
    }
}
