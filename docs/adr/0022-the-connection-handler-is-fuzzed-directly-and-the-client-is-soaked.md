# 22. The connection handler is fuzzed directly, and the client is soaked

## Status

Accepted

## Context

The rules that keep a connection sound under concurrency live in the connection handler's state machine: which operation may run in which state, what a send failure or a dropped socket moves it to, and that none of it throws (ADR-0015). The client facade sits in front of the handler and guards it, retrying, reconnecting and turning outcomes into results.

A test that reaches the handler only through the facade exercises the interleavings the facade happens to produce. A fault the facade masks today, by never calling the handler in a certain order, would stay hidden until the facade changed.

## Decision

`ConnectionFuzzTest` drives the connection handler directly, through random interleavings of every operation against sockets that succeed, sockets that fail every send and sockets dropped mid-session, and fails on any throwable. Each run is seeded, and a failure reports the seed that reproduces it.

The soak harness (`tools/soak-harness.php`) covers the other side: it drives the whole client against hostile relays for many iterations and checks that nothing escapes, that connections do not leak and that memory does not grow.

The fuzz test's class carries a fence pointing here.

## Consequences

- An interleaving the handler cannot survive is found whether or not today's facade produces it.
- The fuzz test depends on the handler's operations rather than on the public client, so a change to those operations changes the test with it.
- Do not move the fuzz test behind the facade to make it look like the other acceptance tests: it would then test only what the facade allows.
