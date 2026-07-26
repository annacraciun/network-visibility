# Network Visibility

A Laravel and Vue 3 single-page application for looking up an IP address and visualising its approximate geographic and network information.

## Screenshot

The application provides an IP lookup interface and displays the returned location and network information alongside an interactive map.

![Network Visibility application](docs/images/network-visibility.png)

## What I Built

The application allows a user to enter an IPv4 or IPv6 address and retrieve information including:

- IP address
- City, region, and country
- Latitude and longitude
- Connection type
- IP routing type

The result is displayed through:

- A structured IP details card
- A Google Maps view with a marker based on the returned coordinates

The application is implemented as a Vue 3 SPA hosted within a Laravel application.

The backend exposes an API endpoint for IP lookups and uses a dedicated `IpLookupService` to communicate with the IPStack API. The frontend uses the Vue 3 Composition API and Tailwind CSS.

## API Choice

I chose IPStack because IP addresses provide an interesting starting point for exploring the relationship between network data and physical geography. A single IP lookup can return both location and network information, allowing me to build a simple explorer that turns otherwise abstract technical data into something visual and easier to understand through an interactive map.

The map integration uses `@fawmi/vue-google-maps`. To run the application a Google Maps API key is required and should be configured as `VITE_GOOGLE_MAPS_API_KEY`.

## Trade-offs and Future Improvements

For the scope of this task, the application intentionally keeps the architecture relatively simple.

With more time, I would consider:

- Adding automated backend tests for validation, successful lookups, and external API failures.
- Adding frontend tests for the lookup form and result components.
- Improving error handling to distinguish between validation errors, API errors, rate limits, and unavailable services.
- Adding caching for repeated lookups and rate limiting for the lookup endpoint.
- Improving the loading state with a dedicated loading indicator.

The current implementation prioritises a clear separation between the Vue frontend, Laravel API endpoint, and external IP geolocation service while keeping the solution appropriately scoped for the task.
