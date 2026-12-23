<?php

namespace App\Http\Controllers;

use App\Models\DartMatch;
use App\Models\Player;
use App\Models\Visit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function show()
    {
        $player = Auth::user();
        $mine = $this->stats($player->id);
        $all = $this->stats();

        $finished = DartMatch::whereNotNull('winner_id');
        $totalMatches = (clone $finished)->count();
        $myMatches = (clone $finished)
            ->where(fn($q) => $q->where('home_id', $player->id)->orWhere('away_id', $player->id));
        $played = (clone $myMatches)->count();
        $wins = (clone $finished)->where('winner_id', $player->id)->count();
        $names = Player::pluck('username', 'id');

        $recent = $myMatches->latest()->limit(25)->get()->map(function ($m) use ($player, $names) {
            $isHome = $m->home_id === $player->id;
            //this function collects and returns the required information which will
            //then be utilised to make the stats tiles
            return [
                'opponent' => $names[$isHome ? $m->away_id : $m->home_id] ?? 'Unknown',
                'format' => $m->type,
                'score' => $isHome ? "$m->home_legs - $m->away_legs" : "$m->away_legs - $m->home_legs",
                'won' => (int) $m->winner_id === $player->id,
            ];
        });

        // global scoring figures are the average per player who has thrown
        $playerCount = max(1, $all['players']);
        $data = [
            'avg' => $mine['avg'],
            'wins' => $wins,
            'totalMatches' => $totalMatches,
            'darts' => $mine['darts'],
            'totalDarts' => $all['darts'],
            'scoring' => collect(['subTon', 'tons', 'oneEighties'])->mapWithKeys(fn($k) => [
                $k => ['player' => $mine[$k], 'average' => $all[$k] / $playerCount],
            ]),
            'matches' => $recent,
        ];
        $winRate = $played ? round($wins / $played * 100) : 0;

        return view('darts.profile', compact('player', 'data', 'winRate'));
    }

    // stats from finished matches, for one player or for everyone
    private function stats(?int $playerId = null): array
    {
        $score = '(CASE WHEN is_bust THEN 0 ELSE score END)';
        $row = Visit::query()
            ->whereHas('leg.match', fn($q) => $q->whereNotNull('winner_id'))
            ->when($playerId, fn($q) => $q->where('player_id', $playerId))
            ->selectRaw("COALESCE(SUM($score), 0) AS points,
                COALESCE(SUM(darts_thrown), 0) AS darts,
                COUNT(DISTINCT player_id) AS players,
                COALESCE(SUM(CASE WHEN $score < 100 THEN 1 ELSE 0 END), 0) AS sub_ton,
                COALESCE(SUM(CASE WHEN $score BETWEEN 100 AND 179 THEN 1 ELSE 0 END), 0) AS tons,
                COALESCE(SUM(CASE WHEN $score = 180 THEN 1 ELSE 0 END), 0) AS one_eighties")
            ->first();

        return [
            'avg' => $row->darts ? round($row->points / $row->darts * 3, 1) : 0,
            'darts' => (int) $row->darts,
            'players' => (int) $row->players,
            'subTon' => (int) $row->sub_ton,
            'tons' => (int) $row->tons,
            'oneEighties' => (int) $row->one_eighties,
        ];
    }

    public function update(Request $request)
    {
        //player update profile function
        //CRUD implementation - update
        $player = Auth::user();
        $data = $request->validate([
            'username' => ['required', 'string', 'max:255', Rule::unique('players')->ignore($player->id)],
            'email' => ['required', 'email', 'max:255', Rule::unique('players')->ignore($player->id)],
            'avatar' => ['required', 'integer', 'between:1,20'],
        ]);
        $player->update($data);

        return back()->with('message', 'Profile updated.');
    }

    public function destroy(Request $request)
    {
        //account delete functionality 
        //CRUD - delete
        $player = Auth::user();
        Auth::logout();

        DB::transaction(function () use ($player) {
            DartMatch::where('home_id', $player->id)->orWhere('away_id', $player->id)->delete();
            $player->delete();
        });

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
