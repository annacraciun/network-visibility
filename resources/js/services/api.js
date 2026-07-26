export const lookupIpAddress = async (ipAddress) => {
    const response = await fetch(
        `/api/ip-lookup/${encodeURIComponent(ipAddress)}`,
        {
            headers: {
                Accept: 'application/json',
            },
        }
    )

    if (!response.ok) {
        throw new Error('Unable to retrieve IP geolocation data.')
    }

    return response.json()
}
