import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../wayfinder'
/**
* @see \App\Http\Controllers\ActivityUpdateController::create
* @see app/Http/Controllers/ActivityUpdateController.php:16
* @route '/activity-updates/create'
*/
export const create = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
})

create.definition = {
    methods: ["get","head"],
    url: '/activity-updates/create',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\ActivityUpdateController::create
* @see app/Http/Controllers/ActivityUpdateController.php:16
* @route '/activity-updates/create'
*/
create.url = (options?: RouteQueryOptions) => {
    return create.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\ActivityUpdateController::create
* @see app/Http/Controllers/ActivityUpdateController.php:16
* @route '/activity-updates/create'
*/
create.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\ActivityUpdateController::create
* @see app/Http/Controllers/ActivityUpdateController.php:16
* @route '/activity-updates/create'
*/
create.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: create.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\ActivityUpdateController::create
* @see app/Http/Controllers/ActivityUpdateController.php:16
* @route '/activity-updates/create'
*/
const createForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: create.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\ActivityUpdateController::create
* @see app/Http/Controllers/ActivityUpdateController.php:16
* @route '/activity-updates/create'
*/
createForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: create.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\ActivityUpdateController::create
* @see app/Http/Controllers/ActivityUpdateController.php:16
* @route '/activity-updates/create'
*/
createForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: create.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

create.form = createForm

/**
* @see \App\Http\Controllers\ActivityUpdateController::store
* @see app/Http/Controllers/ActivityUpdateController.php:36
* @route '/activity-updates'
*/
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/activity-updates',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\ActivityUpdateController::store
* @see app/Http/Controllers/ActivityUpdateController.php:36
* @route '/activity-updates'
*/
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\ActivityUpdateController::store
* @see app/Http/Controllers/ActivityUpdateController.php:36
* @route '/activity-updates'
*/
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\ActivityUpdateController::store
* @see app/Http/Controllers/ActivityUpdateController.php:36
* @route '/activity-updates'
*/
const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\ActivityUpdateController::store
* @see app/Http/Controllers/ActivityUpdateController.php:36
* @route '/activity-updates'
*/
storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

store.form = storeForm

const activityUpdates = {
    create: Object.assign(create, create),
    store: Object.assign(store, store),
}

export default activityUpdates