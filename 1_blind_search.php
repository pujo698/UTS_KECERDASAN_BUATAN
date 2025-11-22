<?php
$graph = [
    'A' => ['B', 'C'],
    'B' => ['D', 'E'],
    'C' => ['F'],
    'D' => ['G'],
    'E' => ['F', 'H'],
    'F' => ['H'],
    'G' => [],
    'H' => ['G'],
];

function BreadthFirstSearch(array $graph, string $start, string $goal): ?array {
    if ($start === $goal) return [$start];
    $queue = new SplQueue();
    $queue->enqueue([$start]); 
    $visited = [$start];

    while (!$queue->isEmpty()) {
        $path = $queue->dequeue();
        $current = end($path);
        if ($current === $goal) return $path;

        if (isset($graph[$current])) {
            foreach ($graph[$current] as $neighbor) {
                if (!in_array($neighbor, $visited)) {
                    $newPath = $path;
                    $newPath[] = $neighbor;
                    $queue->enqueue($newPath);
                    $visited[] = $neighbor;
                }
            }
        }
    }
    return null;
}

function DepthFirstSearch(array $graph, string $start, string $goal): ?array {
    $stack = new SplStack(); 
    $stack->push([$start]); 
    $visited = [];

    while (!$stack->isEmpty()) {
        $path = $stack->pop();
        $current = end($path);

        if ($current === $goal) return $path;
        
        if (!in_array($current, $visited)) {
            $visited[] = $current;
        }

        if (isset($graph[$current])) {
            $neighbors = array_reverse($graph[$current]); 
            foreach ($neighbors as $neighbor) {
                if (!in_array($neighbor, $visited)) {
                    $newPath = $path;
                    $newPath[] = $neighbor;
                    $stack->push($newPath);
                }
            }
        }
    }
    return null;
}