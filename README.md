# FillMyTank

A B2B SaaS platform for gas stations and fuel networks: selling fuel to drivers through a mobile app with a virtual queue. A station registers on the platform and manages its stations, pumps, and staff through a dashboard; a driver finds a station on the map, books a slot at a pump, pays for fuel in the app, and activates the pump via QR code.

A pet/portfolio project demonstrating senior-level engineering: DDD, CQRS, multi-tenancy, event-driven architecture, a hybrid Laravel + Go stack.

## Repository structure

```
fill-my-tank/
├── backend/                   # Laravel application (monolith, system core)
├── queue-allocation-engine/   # Go microservice for booking conflict resolution
├── frontend/                  # Vue/Nuxt application (driver + station dashboard)
├── docker/                    # Dockerfiles, docker-compose, environment configs
├── k8s/                       # Kubernetes manifests (later phase)
├── docs/                      # ADRs, code style, context map, task handoffs (local, untracked)
└── README.md
```

## Status

Initial repository scaffolding. Code implementation has not started yet.
