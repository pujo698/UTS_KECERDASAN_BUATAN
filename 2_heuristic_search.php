<?php
$costs = [
    'A' => ['B' => 5, 'C' => 4], 
    'B' => ['D' => 6, 'E' => 7], 
    'C' => ['F' => 8],
    'D' => ['G' => 10], 
    'E' => ['F' => 3, 'H' => 2], 
    'F' => ['H' => 1],
    'G' => [], 
    'H' => ['G' => 3],
];

$heuristics = [
    'A' => 6, 'B' => 5, 'C' => 4, 'D' => 4, 
    'E' => 2, 'F' => 1, 'G' => 3, 'H' => 0,
];

function HeuristicSearch(array $costs, array $heuristics, string $start, string $goal): array {
    $pq = new SplPriorityQueue();
    $startH = $heuristics[$start] ?? INF;
    $pq->insert(['node' => $start, 'g' => 0, 'path' => [$start]], -$startH); 
    
    $gScore = [$start => 0];
    $visited = [];

    while (!$pq->isEmpty()) {
        $currentEntry = $pq->extract();
        $current = $currentEntry['node'];
        $currentG = $currentEntry['g'];
        $currentPath = $currentEntry['path'];
        
        if (isset($visited[$current]) && $visited[$current] <= $currentG) continue;
        $visited[$current] = $currentG;

        if ($current === $goal) {
            return ['path' => $currentPath, 'cost' => $currentG];
        }

        if (isset($costs[$current])) {
            foreach ($costs[$current] as $neighbor => $cost) {
                $newG = $currentG + $cost;
                
                if (!isset($gScore[$neighbor]) || $newG < $gScore[$neighbor]) {
                    $gScore[$neighbor] = $newG;
                    $neighborH = $heuristics[$neighbor] ?? INF;
                    $neighborF = $newG + $neighborH;
                    
                    $newPath = $currentPath;
                    $newPath[] = $neighbor;
                    
                    $pq->insert(['node' => $neighbor, 'g' => $newG, 'path' => $newPath], -$neighborF);
                }
            }
        }
    }
    return ['path' => null, 'cost' => null];
}