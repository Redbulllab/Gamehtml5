---
slug: sudoku-tips-when-stuck
title: Sudoku tips when stuck: what to check, in order, before you guess
description: Sudoku tips when stuck: rescan each digit, clean up your notes, look for naked pairs and pointing, and use a hint wisely. Real examples from Classic Sudoku Pro.
date: 2027-01-14T08:00:00+07:00
updated: 2027-01-14T08:00:00+07:00
cover: classic-sudoku-pro
games: classic-sudoku-pro, classic-2048-zen, 3d-mahjong, screw-puzzle
blog_category: guides
categories: puzzle
---
The best sudoku tips when stuck are boring but they work: rescan the grid one digit at a time for a number that has only one possible home, then check that your pencil notes are up to date, then look for two cells in the same row, column or box that share the same two candidates. Most "impossible" positions open up at the first step, because the move you missed was a simple one.

If none of that works, you move on to locked candidates, hidden pairs and X-Wing, and only then to a hint. This guide walks through each step in order on real boards from [Classic Sudoku Pro](game:classic-sudoku-pro), a free 9x9 sudoku game on Gamehot, with screenshots of every move. You can open the game and follow along with the same cells.

{{games:classic-sudoku-pro,classic-2048-zen,3d-mahjong,screw-puzzle}}

## A quick refresher on the rules

Sudoku is a 9x9 grid split into nine 3x3 boxes. Some cells start with digits. You fill the rest so that every row, every column and every box contains 1 to 9 exactly once. A proper puzzle has one solution, which means there is always at least one cell you can fill by logic alone. If you feel you have to guess, you have almost always missed something.

To keep things readable, this guide names cells by row and column: R2C3 is row 2 from the top, column 3 from the left. Boxes are numbered 1 to 9, left to right and top to bottom, so box 3 is the top right one.

## How Classic Sudoku Pro works

![Classic Sudoku Pro title screen: puzzle dropdown on 1. Morning Light, Breezy, and the Play button](/storage/blog/sudoku-guide/classic-sudoku-pro-puzzle-select.jpg)

Classic Sudoku Pro has ten named puzzles in four difficulty levels, picked from a dropdown on the title screen:

| No. | Puzzle | Level |
|---|---|---|
| 1 | Morning Light | Breezy |
| 2 | Clover Path | Breezy |
| 3 | Orchard Walk | Breezy |
| 4 | Fern Hollow | Steady |
| 5 | Amber Grove | Steady |
| 6 | Hidden Spring | Steady |
| 7 | Moss Garden | Tricky |
| 8 | Quiet Ridge | Tricky |
| 9 | Moon Terrace | Expert |
| 10 | Evergreen | Expert |

Above the grid you see Time, Score and Mistakes. Below it there is a row of digit buttons and four tools: Notes, Erase, Undo and Hint. The Hint button shows how many you have left, three at the start.

Controls:

- Desktop: click a cell and type a number. Arrow keys move around, N toggles Notes, Backspace erases.
- Mobile: tap an empty cell, then tap a digit.

The rule that shapes everything: three mistakes and the puzzle is lost. Guessing is expensive here.

![Morning Light in Classic Sudoku Pro as it opens: 46 givens, Mistakes 0/3, Hint 3](/storage/blog/sudoku-guide/sudoku-morning-light-starting-grid.jpg)

This is Morning Light, the first puzzle, as it opens: 46 given digits and 35 empty cells. The examples below all come from this board.

## Before you are stuck: clear the easy cells

### Naked singles

A naked single is a cell where only one digit survives once you remove everything already in its row, column and box. Take R7C7. Row 7 already has 8, 4, 9, 7, 3 and 2, so it needs 1, 5 and 6. Column 7 already has 1, 3, 7, 6 and 8, which knocks out 1 and 6. Only 5 is left.

When you click a cell, Classic Sudoku Pro shades its row, column and box, which is exactly the area you need to scan.

![Naked single at R7C7: a 5 placed, its row, column and box shaded, Correct placement, +100](/storage/blog/sudoku-guide/sudoku-naked-single-r7c7.jpg)

A correct digit shows "Correct placement" and adds 100 points. Morning Light starts with seven naked singles: R3C6 is 4, R4C2 is 2, R4C4 is 4, R5C1 is 4, R6C9 is 4, R7C7 is 5 and R7C9 is 6.

### Fill them in a run for the combo

The game rewards correct digits in a row. The second gives +125 with a "2×" tag, the third +150, the fourth +175, and from the fifth on you get +200 with "5× combo". Entering all seven singles back to back took my score to 1,150.

![Seven singles entered in a row: bonuses from +125 to +200, a 5x combo and 1,150 points](/storage/blog/sudoku-guide/sudoku-combo-bonus-1150-points.jpg)

So it pays to find every sure cell first and then enter them in one go.

## Sudoku tips when stuck: check these in order

### 1. Rescan one digit at a time

This is the tip that solves most stuck positions. Instead of asking "what goes in this cell?", pick a digit and ask "where can it go in this row, column or box?". That finds hidden singles, which naked-single scanning misses.

Example: the digit 3 in row 2 of Morning Light. Row 2 has empty cells in columns 3, 4, 5, 7 and 8.

- Column 4 already has a 3 (at R5C4), so R2C4 is out.
- R2C5 is in box 2, which has a 3 at R1C6. Out.
- R2C7 and R2C8 are in box 3, which has a 3 at R3C7. Both out.
- Only R2C3 is left.

R2C3 is a 3, even though the cell on its own still allows 2, 3, 4 and 7. The same board has more of these: the 8 in row 3 can only go in R3C8, and the 1 in row 7 can only go in R7C8.

Go through 1 to 9 in order, and start with digits that already appear six or seven times. They have the fewest places left.

### 2. Clean up your notes

Pencil notes are the small candidate digits you write in a cell's corner. In Classic Sudoku Pro, press Notes or N. The button turns dark green and the status line says "Pencil notes on"; digits you type now go in small instead of as an entry.

![Sudoku tips when stuck: pencil notes 2 and 4 in R1C3, R1C9 and R2C7, a naked pair in box 3](/storage/blog/sudoku-guide/sudoku-tips-when-stuck-pencil-notes-pair.jpg)

The classic reason for being stuck with notes is stale notes. Every time you place a digit, that digit has to come out of the notes in the same row, column and box. Miss one and the grid looks dead when it isn't. Before trying anything clever, go through and update them.

### 3. Look for naked pairs

The screenshot above shows 2 and 4 noted in R1C3, R1C9 and R2C7. Row 1 is only missing 2 and 4, and R2C7 can only be 2 or 4.

Now look at R1C9 and R2C7. Both sit in box 3, and both can only be 2 or 4. Two cells, two digits. You do not know which is which yet, but box 3's 2 and 4 are spoken for. Remove 2 and 4 from every other cell in box 3:

- R2C8 was {4, 6}. Drop the 4 and it is a 6.
- R3C8 was {4, 6, 8}. It becomes {6, 8}.

The same idea works with three cells that share three candidates (a naked triple).

### 4. Check for pointing (locked candidates)

If every cell in a box that can hold a 7 lies on the same row, then the 7 for that row has to be in this box. Cross 7 out of that row's cells in the other two boxes. The same works with columns, and in reverse: if a row's only spots for a digit all fall inside one box, remove that digit from the rest of the box.

### 5. If you are still stuck: hidden pairs and X-Wing

Two more techniques cover most of what is left in puzzles at this level.

A hidden pair is the mirror image of a naked pair. If, inside one row, column or box, two digits can only go in the same two cells, those two cells must hold those two digits. Any other candidates in those cells can be crossed out. Hidden pairs are easy to miss because the two cells may be cluttered with other notes, so look at the digits, not the cells: for each digit, count where it can go in the unit, and watch for two digits that share the same two spots.

X-Wing works across two rows. Suppose a digit, say 5, can only go in two cells in row 2 and in two cells in row 6, and those cells sit in the same two columns. Whichever way the 5s fall, one goes in each of those columns. So 5 can be removed from every other cell in those two columns. The same pattern works with two columns and two rows swapped.

Neither of these is needed for the Breezy puzzles. If you reach for them on Morning Light, step back to step 1.

### 6. Spend a hint, carefully

Hint fills the correct digit into the cell you have selected. I selected R8C1 and pressed Hint: it placed a 6, the status read "Hint placed", the counter dropped from 3 to 2 and the score stayed at 1,150.

![Hint used on R8C1: the game places a 6, Hint placed, two hints left](/storage/blog/sudoku-guide/sudoku-hint-placed-r8c1.jpg)

With three per puzzle, use a hint on the cell with the fewest candidates. Filling one of those tends to unlock its neighbours.

## What happens when you guess

I typed a 9 into R2C8 on purpose (the answer is 6) to see what the game does.

![A wrong 9 at R2C8: clashing 9s shown in red, Conflict in a row, column, or box, Mistakes 1/3](/storage/blog/sudoku-guide/sudoku-wrong-digit-conflict.jpg)

The wrong digit turns red on a pink cell, and the 9s it clashes with (R2C1 in the same row, R4C8 in the same column, R3C9 in the same box) light up red too. The status says "Conflict in a row, column, or box" and Mistakes goes to 1/3. The digit stays on the board until you Undo or Erase it.

Each guess risks a third of your lives. On a hard puzzle, a guess that does not clash right away can still be wrong, and you may only find out ten moves later. Prove every digit before you enter it.

## What makes the Expert puzzles harder

![Moon Terrace, an Expert puzzle in Classic Sudoku Pro, with only 28 given digits](/storage/blog/sudoku-guide/sudoku-expert-moon-terrace-grid.jpg)

Moon Terrace, puzzle 9 at Expert, starts with 28 givens compared with Morning Light's 46. On the opening board there is no naked single at all, and exactly one hidden single: the 1 in row 4 has to go in R4C7.

I tried solving Moon Terrace with singles only. It filled seven cells and then stopped with 46 still empty. From there you need full notes, naked pairs and pointing, so being stuck on Moon Terrace after a good start is normal.

A sensible route through the game is Breezy puzzles to learn singles, Steady and Tricky to get used to notes, then Moon Terrace and Evergreen.

## Habits that keep you from getting stuck

- Fill every sure cell before you start noting. Each digit you place removes candidates elsewhere.
- Note the whole grid on hard puzzles, and only the awkward cells on easy ones.
- After every entry, update notes in the same row, column and box straight away.
- When a cell has two candidates, look along its row, column and box for a twin.
- Take a break. Pause is right under the tools, and a fresh look often spots the hidden single you walked past.

## More puzzle games

For more logic games on the site, [free puzzle games online](post:puzzle-games) covers nine of them, including this one. [Classic 2048 Zen](game:classic-2048-zen) is the sliding number puzzle on a 4x4 grid. If you want something based on matching instead of numbers, there is a [beginner's guide to mahjong solitaire](post:mahjong-solitaire-guide) and [3D Physics Mahjong](game:3d-mahjong) to play. [Screw Jam: Unbolt Everything](game:screw-puzzle) is about the order in which you remove bolts, and the [screw puzzle guide](post:screw-puzzle-3d) explains how to solve it. Everything else is under [puzzle games](category:puzzle).

## FAQ

### What do you do when you're stuck in sudoku?

Rescan each digit from 1 to 9 for a spot it can only go in, update your pencil notes, then look for naked pairs and pointing. Only use a hint if those fail.

### Is it OK to guess in sudoku?

A proper sudoku never needs a guess. In Classic Sudoku Pro a wrong digit also costs one of your three allowed mistakes.

### What is a hidden single?

A digit that has only one possible cell in a row, column or box, even though that cell itself may still allow other digits. In Morning Light, the 3 in row 2 can only go in R2C3.

### What is a naked pair?

Two cells in the same row, column or box whose candidates are the same two digits. Those digits are locked into those two cells, so you remove them from every other cell in that unit.

### How many hints and mistakes do you get in Classic Sudoku Pro?

Three hints per puzzle, and three mistakes end the puzzle. When I used a hint the score did not change.

### Do I need an account to play?

No. Classic Sudoku Pro runs in the browser on desktop and mobile and you can play as a guest. A free account saves XP, levels and badges.

Read next: [Memory and logic games for adults: 8 to play in your browser](post:memory-brain-games).

