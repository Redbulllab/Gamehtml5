---
slug: how-to-win-gomoku
title: How to win gomoku: open fours, forks and beating the AI
description: How to win gomoku: build open threes, turn them into an open four, and make forks that create two threats at once. A worked win against Gomoku AI Pro, free in your browser.
date: 2026-12-21
updated: 2026-12-21
cover: gomoku-ai-pro
games: gomoku-ai-pro, chess-game, chinese-chess-solo, xiangqi-endgame-pro
blog_category: guides
categories: co
---
How to win gomoku comes down to one idea: create two threats with a single move. Your opponent can only block one, so the other becomes five in a row. You get there by building open threes (three stones in a line with both ends empty), turning one into an open four (four in a row with both ends empty, which can't be stopped), and looking for moves that make two of those threats at once, called forks. On defence, block every open three before it grows and never ignore a four.

This guide explains each of those shapes, then walks through a real win against [Gomoku AI Pro](game:gomoku-ai-pro), a free five-in-a-row game on Gamehot with a 15 by 15 board and an AI that runs in your browser. Its ten stages, from Beginner to Grandmaster, each come with a hint that teaches one of these ideas.

The game is free and you can play as a guest with nothing to download.

{{games:gomoku-ai-pro,chess-game,chinese-chess-solo,xiangqi-endgame-pro}}

## Gomoku rules in one minute

![How to win gomoku: the Gomoku AI Pro title screen with its 15 by 15 board and stage list](/storage/blog/gomoku-5-in-a-row/how-to-win-gomoku-ai-pro-title.jpg)

Two players take turns placing stones on the intersections of a grid. The first to get five in an unbroken line, horizontally, vertically or diagonally, wins. Stones never move or get captured once placed.

Different rule sets exist. Freestyle gomoku counts any line of five or more. Some tournament rules accept exactly five only, and renju adds restrictions on the first player to offset the advantage of moving first. In Vietnam, where the game is called caro, a common house rule says a five blocked by the opponent at both ends doesn't count.

Gomoku AI Pro uses the simple rule: any five in a row wins. I checked this on the board. In the Hidden Fork stage I completed five black stones from F8 to K8 with white stones on both E8 and L8, and the game still announced "Five in a row. Stage cleared." So in this game, filling the gap between two enemy stones is a legal way to win, for you and for the AI.

## How to play Gomoku AI Pro

The title screen reads "The Five-in-a-Row Club" and "Read the board. Make your five." Pick a stage from the list and press Play. The bottom corners say 15 × 15 Board and Offline AI.

- Desktop: click an empty intersection to place a stone.
- Mobile: tap an empty intersection.
- You play Black and the AI plays White. Files are lettered A to P (skipping I) and ranks are numbered 1 to 15, which makes positions easy to describe.
- Pause sits under the board. After a win you get Next stage, Play again and Stage select.

Good moves add to your score. In Hidden Fork mine went from 0 to 150 after the first move, 300 after the second and 1,350 when I cleared the stage. Games are short, so retry as often as you like.

## The 10 stages and their hints

![Stage 10, The Final Stone (Grandmaster): black and white stones already placed, with the hint to find a second threat](/storage/blog/gomoku-5-in-a-row/gomoku-ai-pro-the-final-stone.jpg)

The stages are grouped into six ranks, and the AI looks further ahead and defends harder at each step. Stage 1 starts on an empty board; from stage 2 on, some stones are already placed, so you start in the middle of a position.

| Stage | Name | Rank | Hint shown in the game |
|---|---|---|---|
| 01 | First Light | Beginner | Build a line with both ends open. |
| 02 | Crossing Paths | Beginner | Extend through the center before spreading out. |
| 03 | Open Sky | Apprentice | Look for three stones with room at both ends. |
| 04 | Sidewind | Apprentice | A diagonal can turn a quiet move into a threat. |
| 05 | Hidden Fork | Challenger | Make two open threes on the same move. |
| 06 | Quiet Defense | Challenger | Close the opponent's three before it can grow. |
| 07 | Twin Rivers | Expert | Find an intersection that connects two plans. |
| 08 | Turning Tide | Expert | A forcing move can buy time to defend. |
| 09 | Ember Line | Master | Check both ends of every four before you play. |
| 10 | The Final Stone | Grandmaster | Read the reply, then find your second threat. |

Read top to bottom, the hints are a compact gomoku course: open lines, open threes, forks, defence and forcing moves. The rest of this guide expands on each.

## Gomoku shapes you need to know

### Open and closed lines

- Open three: `_ X X X _`. If it isn't blocked, it becomes an open four next move. The game's own tip: an open three forces a reply.
- Closed three: `O X X X _`. Only one side can grow, so adding a stone makes a closed four at best.
- Split three: `_ X X _ X _`. It looks loose but is as dangerous as a solid open three, and it is easy to miss.
- Open four: `_ X X X X _`. Your opponent can block one end; you play the other. This is a won position.
- Closed four: `O X X X X _`. It doesn't win by itself, but your opponent must block the open end right away, so it lets you choose where their next stone goes.

### Forks: the usual way to win

A fork is a single move that creates two threats. The common ones:

- Three-three: two open threes at once. This is the Hidden Fork hint. Some strict rule sets forbid it for the first player, but Gomoku AI Pro doesn't mention any such rule, and my three-three in Hidden Fork was accepted.
- Four-three: a closed four plus an open three. The opponent has to answer the four, and your three becomes an open four.
- Four-four: two fours at once. Only one can be blocked.

### Forcing moves

A closed four is a forcing move: the reply is fixed. Chaining forcing moves lets you place stones where you want while the opponent can only react, which is how strong players set up a fork. The Turning Tide hint uses the same idea for defence: a forcing move buys you a tempo to fix a weakness.

## A worked win: Hidden Fork, step by step

![Hidden Fork after H8: Black's cross shape makes two open threes, and the AI answers at L8](/storage/blog/gomoku-5-in-a-row/gomoku-ai-pro-hidden-fork-h8-fork.jpg)

Hidden Fork starts with four black stones on H9, G8, J8 and H7, surrounding an empty H8. Five white stones sit to the right.

1. I played H8. That made the vertical line H7, H8, H9 and the horizontal line G8, H8, J8 at the same time, both open threes. That is the fork the hint asks for. The AI didn't block either one; it played L8, to the right of the horizontal line with K8 still empty between.
2. I played F8. The horizontal line became F8, G8, H8, J8, a four with E8 empty on the left and K8 empty on the right: an open four. The AI blocked E8.
3. I played K8 for five in a row, F8 to K8.

![Black's four from F8 to J8 after the AI blocks E8, with K8 still open](/storage/blog/gomoku-5-in-a-row/gomoku-ai-pro-open-four-blocked-e8.jpg)

Even if the horizontal line had been stopped, the vertical three was still there to extend to H10 or H6. That is the point of a fork: when one threat is answered, the other one wins.

![Gomoku AI Pro shows Five in a row, stage 5 cleared with 1,350 points](/storage/blog/gomoku-5-in-a-row/gomoku-ai-pro-five-in-a-row-stage-cleared.jpg)

## A checklist for every move

Most lost games come from skipping a step, not from missing a brilliant idea. Before each stone, run through this list in order:

1. Can I make five right now? Then do it.
2. Does the AI have a four, open or closed? Block it. Check both ends, as the Ember Line hint says.
3. Does the AI have an open three or a split three? Block it, ideally at the end that also helps you.
4. Can I make a fork: two open threes, a four and a three, or two fours? Play it.
5. Can I make a closed four that forces a reply and sets up a fork next move? Play it.
6. Otherwise, build: add a stone that sits on two of your potential lines at once, which is what the Twin Rivers hint means by an intersection that connects two plans.

Steps 2 and 3 come before your own attack because the AI will win first if you ignore them. A four-three for you is useless if the AI already has an open four.

## How to open a game

On the empty board of First Light, start at or near the center. Stones in the middle can grow in all eight directions; stones near the edge lose half of them. Crossing Paths starts with one black and one white stone already in the middle, and its hint, extend through the center before spreading out, is good general advice: build a compact group first, then branch out once you have two or three lines going.

When the AI places a stone next to yours, answer diagonally or one step away rather than directly in line with its stone. That keeps your options open in more directions while still getting in the way of its lines.

## Notes on the early stages

- Open Sky (stage 3) gives you a small cluster to work with. Look for the three that has space on both sides, exactly as the hint says, and extend it before the AI notices.
- Sidewind (stage 4) is about diagonals. The winning line there is easy to miss if you only scan rows and columns.
- Quiet Defense (stage 6) flips the job: the AI has a three that will become dangerous. Block it first, then attack.
- Turning Tide (stage 8) starts with a long diagonal of stones from both sides. Use a forcing four to gain the tempo you need to patch your own weak spot.

## Tips for beating the AI

- Before you attack, check whether the AI has a four you must block. This is the third tip in the game's description, and it's the mistake I made most often on the Expert stages.
- Block open threes as soon as they appear. Once a three becomes an open four, it is too late.
- Play near the center and near your own stones. A stone far from everything contributes to no line.
- When you block, pick the point that also extends one of your lines. A move that defends and attacks at once is the best move on the board.
- Count diagonals. Beginners overlook them more than any other line, which is what the Sidewind hint is about.
- Remember that in this game a five blocked at both ends still wins. A broken line like `O O _ O O` becomes five the moment the gap is filled, even if both ends are covered.
- After every AI move, ask what it threatens before you ask what you want. The Grandmaster hint says the same: read the reply, then find your second threat.

## Board size and playing with a friend

Gomoku AI Pro uses a 15 by 15 board, 225 intersections, which is the standard size for gomoku. If you only know tic-tac-toe on a 3 by 3 grid, the jump is big: there is room to build several threats in different directions at once.

The game is against the AI only. It has no same-device two-player mode and no online play. To compete with a friend, both of you can play the same stage and see who clears more. For a board game two people can play on one device, [Chess Game](game:chess-game) has a Local 2P mode, and the [2 player games on one computer](post:two-player-games) guide lists all of the site's same-device games.

If you enjoy board games against the computer, the [xiangqi for beginners guide](post:xiangqi-vs-computer) covers [Chinese Chess Solo](game:chinese-chess-solo) and [Xiangqi Endgame Puzzles](game:xiangqi-endgame-pro). More are in [board games](category:co).

## FAQ

### What is the fastest way to win gomoku?

Make a fork: one move that creates two threats, such as two open threes, or a four and an open three. The opponent can only block one.

### Does the first player have an advantage in gomoku?

Yes. In freestyle gomoku the first player has a large advantage, which is why rule sets like renju restrict the first player. Gomoku AI Pro doesn't add those restrictions.

### Does a blocked five count in Gomoku AI Pro?

Yes. I completed a five with white stones on both ends and the game counted it as a win.

### How do you defend in gomoku?

Block every open three and every four immediately, and when you block, choose the end that also helps your own lines.

### Can I play gomoku against the computer for free?

Yes. Gomoku AI Pro is free, runs in the browser with an offline AI, and works with a mouse or touch.

Read next: [Board games vs computer: chess, xiangqi, gomoku and ludo](post:board-games-vs-ai).

