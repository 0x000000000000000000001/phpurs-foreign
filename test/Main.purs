module Test.Main where

import Prelude

import Control.Monad.Except (runExcept)
import Data.Array as Array
import Data.Either (Either(..), isLeft)
import Data.Maybe (Maybe(..))
import Effect (Effect)
import Effect.Console (log)
import Foreign
  ( Foreign
  , ForeignError(..)
  , isArray
  , isNull
  , isUndefined
  , readArray
  , readBoolean
  , readChar
  , readInt
  , readNull
  , readNullOrUndefined
  , readNumber
  , readString
  , renderForeignError
  , tagOf
  , typeOf
  , unsafeFromForeign
  , unsafeToForeign
  )
import Foreign.Index (readIndex, readProp)
import Foreign.Keys (keys)
import Test.Assert (assert, assertEqual)

main :: Effect Unit
main = do
  log "Foreign: primitive readers and type predicates"
  assertEqual { expected: Right "hello", actual: runExcept (readString (unsafeToForeign "hello")) }
  assertEqual { expected: Right 'x', actual: runExcept (readChar (unsafeToForeign "x")) }
  assertEqual { expected: Right true, actual: runExcept (readBoolean (unsafeToForeign true)) }
  assertEqual { expected: Right false, actual: runExcept (readBoolean (unsafeToForeign false)) }
  assertEqual { expected: Right 42, actual: runExcept (readInt (unsafeToForeign 42)) }
  assertEqual { expected: Right 3.5, actual: runExcept (readNumber (unsafeToForeign 3.5)) }
  assertEqual { expected: "string", actual: typeOf (unsafeToForeign "abc") }
  assertEqual { expected: "boolean", actual: typeOf (unsafeToForeign true) }
  assertEqual { expected: "number", actual: typeOf (unsafeToForeign 3.5) }
  assertEqual { expected: "String", actual: tagOf (unsafeToForeign "abc") }
  assert $ isArray (unsafeToForeign [ 1, 2, 3 ])
  assert $ not (isArray (unsafeToForeign "not-array"))
  assert $ not (isNull (unsafeToForeign 0))
  assert $ not (isUndefined (unsafeToForeign 0))

  log "Foreign: type mismatches produce Left errors"
  assert $ isLeft (runExcept (readString (unsafeToForeign 123)))
  assert $ isLeft (runExcept (readInt (unsafeToForeign "123")))
  assert $ isLeft (runExcept (readBoolean (unsafeToForeign 1)))
  assert $ isLeft (runExcept (readChar (unsafeToForeign "ab")))
  assert $ isLeft (runExcept (readArray (unsafeToForeign { a: 1 })))

  log "Foreign: readArray and unsafeFromForeign"
  case runExcept (readArray (unsafeToForeign [ 10, 20, 30 ])) of
    Right arr -> do
      assertEqual { expected: 3, actual: Array.length arr }
      assertEqual { expected: [ 10, 20, 30 ], actual: map (unsafeFromForeign :: Foreign -> Int) arr }
    Left _ -> assert false

  log "Foreign: readNull / readNullOrUndefined on non-null value"
  assertEqual { expected: Right (Just "ok"), actual: runExcept (readNull (unsafeToForeign "ok") >>= traverseMaybe readString) }
  assertEqual { expected: Right (Just 7), actual: runExcept (readNullOrUndefined (unsafeToForeign 7) >>= traverseMaybe readInt) }

  log "Foreign.Index and Foreign.Keys"
  let rec = unsafeToForeign { alpha: 1, beta: "two" }
  assertEqual { expected: Right 1, actual: runExcept (readProp "alpha" rec >>= readInt) }
  assertEqual { expected: Right "two", actual: runExcept (readProp "beta" rec >>= readString) }
  assert $ isLeft (runExcept (readProp "missing" rec >>= readInt))
  case runExcept (keys rec) of
    Right ks -> assertEqual { expected: [ "alpha", "beta" ], actual: Array.sort ks }
    Left _ -> assert false

  let arrF = unsafeToForeign [ "first", "second" ]
  assertEqual { expected: Right "first", actual: runExcept (readIndex 0 arrF >>= readString) }
  assertEqual { expected: Right "second", actual: runExcept (readIndex 1 arrF >>= readString) }
  assert $ isLeft (runExcept (readIndex 5 arrF >>= readString))

  log "Foreign: renderForeignError"
  assertEqual { expected: "Error message", actual: renderForeignError (ForeignError "Error message") }
  assertEqual { expected: "Type mismatch: expected String, found Int", actual: renderForeignError (TypeMismatch "String" "Int") }

  log "All Foreign tests passed."
  where
  traverseMaybe :: forall m a b. Applicative m => (a -> m b) -> Maybe a -> m (Maybe b)
  traverseMaybe _ Nothing = pure Nothing
  traverseMaybe f (Just x) = Just <$> f x
