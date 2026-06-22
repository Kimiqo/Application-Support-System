import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../wayfinder'
/**
* @see \App\Http\Controllers\HandoverController::index
* @see app/Http/Controllers/HandoverController.php:17
* @route '/daily-tracker'
*/
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/daily-tracker',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\HandoverController::index
* @see app/Http/Controllers/HandoverController.php:17
* @route '/daily-tracker'
*/
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\HandoverController::index
* @see app/Http/Controllers/HandoverController.php:17
* @route '/daily-tracker'
*/
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\HandoverController::index
* @see app/Http/Controllers/HandoverController.php:17
* @route '/daily-tracker'
*/
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\HandoverController::index
* @see app/Http/Controllers/HandoverController.php:17
* @route '/daily-tracker'
*/
const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\HandoverController::index
* @see app/Http/Controllers/HandoverController.php:17
* @route '/daily-tracker'
*/
indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\HandoverController::index
* @see app/Http/Controllers/HandoverController.php:17
* @route '/daily-tracker'
*/
indexForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

index.form = indexForm

const dailyTracker = {
    index: Object.assign(index, index),
}

export default dailyTracker