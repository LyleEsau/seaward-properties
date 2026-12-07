#!/usr/bin/env node
/**
 * Download the demo photos listed in content/photos.json through the official
 * Unsplash API, and write content/CREDITS.md.
 *
 * Needs a free Unsplash developer key in .env:  UNSPLASH_ACCESS_KEY=...
 * Run:  node --env-file=.env bin/fetch-photos.mjs
 *
 * Resumable: files already in content/images are skipped. Demo keys allow
 * 50 requests an hour; if the limit is hit, run it again later.
 */
import fs from 'node:fs/promises';
import path from 'node:path';

const root = path.resolve( import.meta.dirname, '..' );
const manifest = JSON.parse( await fs.readFile( path.join( root, 'content/photos.json' ), 'utf8' ) );
const outDir = path.join( root, 'content/images' );
const key = process.env.UNSPLASH_ACCESS_KEY;

if ( ! key ) {
	console.error( 'UNSPLASH_ACCESS_KEY is not set. Add it to .env and run: node --env-file=.env bin/fetch-photos.mjs' );
	process.exit( 1 );
}

await fs.mkdir( outDir, { recursive: true } );
const exists = async ( f ) => fs.access( f ).then( () => true, () => false );
const api = ( url ) => fetch( url, { headers: { Authorization: `Client-ID ${ key }`, 'Accept-Version': 'v1' } } );

let fetched = 0;
let skipped = 0;
for ( const [ cdnId, [ , , photoId ] ] of Object.entries( manifest.photos ) ) {
	const file = path.join( outDir, `unsplash-${ cdnId }.jpg` );
	if ( await exists( file ) ) {
		skipped++;
		continue;
	}

	// The download endpoint is the one Unsplash asks apps to call: it counts the download for the photographer.
	const res = await api( `https://api.unsplash.com/photos/${ photoId }/download` );
	if ( 403 === res.status || '0' === res.headers.get( 'x-ratelimit-remaining' ) ) {
		console.log( `Rate limit reached after ${ fetched } downloads. Run again in an hour to continue.` );
		break;
	}
	if ( ! res.ok ) {
		console.error( `${ photoId }: API error ${ res.status }` );
		continue;
	}
	const { url } = await res.json();

	// Resized on Unsplash's image servers: 1600px wide, quality 75.
	const img = await fetch( `${ url }&w=1600&q=75&fm=jpg&fit=max` );
	if ( ! img.ok ) {
		console.error( `${ photoId }: image error ${ img.status }` );
		continue;
	}
	await fs.writeFile( file, Buffer.from( await img.arrayBuffer() ) );
	fetched++;
	console.log( `ok  ${ photoId }` );
}

// Credits (the Unsplash License does not require them, but it is good practice).
const lines = [
	'# Photo credits',
	'',
	'Seaward Properties is fictional. Photos are from [Unsplash](https://unsplash.com) under the',
	'[Unsplash License](https://unsplash.com/license). Agent avatars are generated monograms.',
	'',
	'| Photo | Photographer | Description |',
	'|---|---|---|',
	...Object.values( manifest.photos ).map(
		( [ who, alt, photoId ] ) => `| [${ photoId }](https://unsplash.com/photos/${ photoId }) | [@${ who }](https://unsplash.com/@${ who }) | ${ alt } |`
	),
	'',
];
await fs.writeFile( path.join( root, 'content/CREDITS.md' ), lines.join( '\n' ) );

console.log( `Done: ${ fetched } downloaded, ${ skipped } already present, ${ Object.keys( manifest.photos ).length } total.` );
